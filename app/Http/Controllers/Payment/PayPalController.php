<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\FirestoreAppointmentSync;
use App\Services\PayPalClient;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PayPalController extends Controller
{
    public function __construct(private PayPalClient $client)
    {
    }

    public function handleReturn(Request $request, FirestoreAppointmentSync $firestoreSync)
    {
        $orderId = $request->query('token');
        if (!$orderId) {
            return redirect()->route('appointments.create')
                ->withErrors(['paypal' => 'No se recibio el token de PayPal.']);
        }

        $appointment = Appointment::where('payment_reference', $orderId)
            ->where('payment_method', 'paypal')
            ->first();

        if (!$appointment) {
            return redirect()->route('appointments.create')
                ->withErrors(['paypal' => 'No se encontro la cita asociada al pago.']);
        }

        $capture = $this->client->captureOrder($orderId);
        $status = $capture['status'] ?? null;

        if ($status !== 'COMPLETED') {
            return redirect()->route('appointments.create')
                ->withErrors(['paypal' => 'El pago no se completo.']);
        }

        $captureId = $capture['purchase_units'][0]['payments']['captures'][0]['id'] ?? null;

        $appointment->update([
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'confirmed_at' => Carbon::now(),
            'payment_capture_id' => $captureId,
        ]);
        $firestoreSync->syncPaymentStatus($appointment->fresh());

        return redirect()->route('appointments.create')
            ->with('status', 'Pago confirmado. Tu cita quedo reservada.');
    }

    public function handleCancel(Request $request, FirestoreAppointmentSync $firestoreSync)
    {
        $orderId = $request->query('token');
        if ($orderId) {
            Appointment::where('payment_reference', $orderId)
                ->where('payment_method', 'paypal')
                ->update([
                    'status' => 'cancelled',
                    'payment_status' => 'unpaid',
                    'cancelled_at' => Carbon::now(),
                    'cancellation_reason' => 'Pago cancelado en PayPal.',
                ]);

            $appointment = Appointment::where('payment_reference', $orderId)
                ->where('payment_method', 'paypal')
                ->first();
            if ($appointment) {
                $firestoreSync->syncPaymentStatus($appointment);
            }
        }

        return redirect()->route('appointments.create')
            ->withErrors(['paypal' => 'Pago cancelado. Puedes intentar de nuevo.']);
    }
}
