<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Barber;
use App\Models\Haircut;
use App\Models\Service;
use App\Services\FirestoreAppointmentSync;
use App\Services\PayPalClient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    private const DEFAULT_BARBER_ID = 1;

    public function create()
    {
        $haircuts = Haircut::where('is_active', true)
            ->where('price', '>', 0)
            ->orderBy('name')
            ->get();
        $services = collect();

        if (Schema::hasTable('services')) {
            $services = Service::where('is_active', true)->orderBy('name')->get();
        }

        return view('appointments.create', compact('services', 'haircuts'));
    }

    public function store(Request $request, PayPalClient $payPal, FirestoreAppointmentSync $firestoreSync)
    {
        $hasServicesTable = Schema::hasTable('services');

        $rules = [
            'haircut_id' => ['required', 'integer', 'exists:haircuts,id'],
            'service_ids' => ['nullable', 'array'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'payment_method' => ['required', 'in:paypal,bank_transfer,stripe_simulation'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];

        $rules['service_ids.*'] = $hasServicesTable
            ? ['integer', 'exists:services,id']
            : ['integer'];

        $validated = $request->validate($rules);

        // En esta pantalla siempre se trabaja con el barbero fijo ID 1.
        $barber = $hasServicesTable
            ? Barber::with('services')->whereKey(self::DEFAULT_BARBER_ID)->where('is_active', true)->first()
            : Barber::whereKey(self::DEFAULT_BARBER_ID)->where('is_active', true)->first();

        if (!$barber) {
            throw ValidationException::withMessages([
                'barber_id' => 'El barbero por defecto (ID 1) no existe o está inactivo.',
            ]);
        }

        $haircut = Haircut::findOrFail($validated['haircut_id']);
        $selectedServiceIds = array_values(array_unique($validated['service_ids'] ?? []));
        $services = collect();
        if ($hasServicesTable && !empty($selectedServiceIds)) {
            $services = Service::whereIn('id', $selectedServiceIds)->get()->keyBy('id');
        }

        $baseHaircutDuration = (int) config('appointments.default_haircut_duration_minutes', 45);
        $totalDuration = $baseHaircutDuration;
        $totalAmount = (float) ($haircut->price ?? 0);
        $attachData = [];

        foreach ($selectedServiceIds as $serviceId) {
            $service = $services->get($serviceId);
            if (!$service) {
                continue;
            }

            $price = $service->price;
            $duration = $service->duration_minutes;

            // Solo aplicar precios personalizados si el barbero tiene esos servicios.
            if ($hasServicesTable) {
                $barberService = $barber->services->firstWhere('id', $serviceId);
                if ($barberService) {
                    if ($barberService->pivot->price_override !== null) {
                        $price = $barberService->pivot->price_override;
                    }
                    if ($barberService->pivot->duration_override !== null) {
                        $duration = $barberService->pivot->duration_override;
                    }
                }
            }

            $totalAmount += $price;
            $totalDuration += $duration;

            $attachData[$serviceId] = [
                'price' => $price,
                'duration_minutes' => $duration,
            ];
        }

        $scheduledAt = Carbon::parse($validated['scheduled_at']);
        $endsAt = (clone $scheduledAt)->addMinutes($totalDuration);
        $approvalUrl = null;
        $createdAppointment = null;

        DB::beginTransaction();

        try {
            $appointment = Appointment::create([
                'user_id' => Auth::id(),
                'barber_id' => $barber->id,
                'scheduled_at' => $scheduledAt,
                'ends_at' => $endsAt,
                'total_duration_minutes' => $totalDuration,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($hasServicesTable && !empty($attachData)) {
                $appointment->services()->attach($attachData);
            }

            if ($validated['payment_method'] === 'paypal') {
                $currency = config('services.paypal.currency', 'MXN');
                $order = $payPal->createOrder([
                    'intent' => 'CAPTURE',
                    'purchase_units' => [[
                        'reference_id' => 'appointment-' . $appointment->id,
                        'custom_id' => (string) $appointment->id,
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => number_format($totalAmount, 2, '.', ''),
                        ],
                    ]],
                    'application_context' => [
                        'return_url' => route('payments.paypal.return'),
                        'cancel_url' => route('payments.paypal.cancel'),
                    ],
                ]);

                $approvalUrl = collect($order['links'] ?? [])->firstWhere('rel', 'approve')['href'] ?? null;

                if (!$approvalUrl) {
                    throw new \RuntimeException('PayPal approval URL not found.');
                }

                $appointment->update([
                    'payment_reference' => $order['id'] ?? null,
                ]);
            }

            DB::commit();
            $createdAppointment = $appointment;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        // Sincroniza la cita a Firestore para que aparezca en la vista Firebase Hosting.
        if ($createdAppointment) {
            $firestoreSync->syncAppointment(
                appointment: $createdAppointment->fresh()->loadMissing(['user', 'barber', 'services']),
                haircutName: $haircut->name ?? null
            );
        }

        if ($validated['payment_method'] === 'paypal') {
            return redirect()->away($approvalUrl);
        }

        if ($validated['payment_method'] === 'stripe_simulation' && $createdAppointment) {
            return redirect()->route('payments.stripe.simulation.show', $createdAppointment);
        }

        return redirect()
            ->route('appointments.create')
            ->with('status', 'Tu cita fue creada. Te enviaremos la confirmacion por email.');
    }
}
