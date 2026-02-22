<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\FirestoreAppointmentSync;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StripeSimulationController extends Controller
{
    public function show(Appointment $appointment)
    {
        abort_unless($appointment->user_id === Auth::id(), 403);

        return view('payments.stripe-simulation', [
            'appointment' => $appointment->loadMissing(['user', 'barber', 'services']),
            'stripePublishableKey' => config('services.stripe.publishable_key'),
        ]);
    }

    public function complete(Request $request, Appointment $appointment, FirestoreAppointmentSync $firestoreSync)
    {
        abort_unless($appointment->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'stripe_token' => ['nullable', 'string', 'max:255'],
        ]);

        $reference = $validated['stripe_token'] ?? ('sim_' . Str::random(18));

        $appointment->update([
            'payment_method' => 'stripe_simulation',
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'confirmed_at' => Carbon::now(),
            'payment_reference' => $reference,
        ]);
        $firestoreSync->syncPaymentStatus($appointment->fresh());

        return redirect()
            ->route('appointments.create')
            ->with('status', 'Pago simulado con Stripe completado. Tu cita quedo confirmada.');
    }
}
