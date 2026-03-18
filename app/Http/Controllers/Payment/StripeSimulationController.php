<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\FirestoreAppointmentSync;
use App\Services\StripeClient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class StripeSimulationController extends Controller
{
    public function show(Appointment $appointment, StripeClient $stripe)
    {
        abort_unless($appointment->user_id === Auth::id(), 403);

        $publishableKey = config('services.stripe.publishable_key');
        $secretKey = config('services.stripe.secret_key');
        $currency = strtolower((string) config('services.stripe.currency', 'mxn'));
        $stripeClientSecret = null;
        $stripeError = null;

        if (!is_string($publishableKey) || !str_starts_with($publishableKey, 'pk_')) {
            $stripeError = 'Falta configurar STRIPE_PUBLISHABLE_KEY con una llave valida.';
        } elseif (!is_string($secretKey) || !str_starts_with($secretKey, 'sk_')) {
            $stripeError = 'Falta configurar STRIPE_SECRET_KEY para cobro real.';
        } else {
            try {
                $amountInCents = (int) round(((float) $appointment->total_amount) * 100);

                if ($amountInCents <= 0) {
                    throw new \RuntimeException('El monto de la cita no es valido para cobrar.');
                }

                $intent = $stripe->createPaymentIntent([
                    'amount' => $amountInCents,
                    'currency' => $currency,
                    'payment_method_types[]' => 'card',
                    'description' => 'Cita #' . $appointment->id . ' - Lienzo',
                    'metadata[appointment_id]' => (string) $appointment->id,
                    'metadata[user_id]' => (string) $appointment->user_id,
                    'receipt_email' => (string) ($appointment->user->email ?? ''),
                ]);

                $stripeClientSecret = $intent['client_secret'] ?? null;
                $appointment->update([
                    'payment_reference' => $intent['id'] ?? $appointment->payment_reference,
                ]);
            } catch (\Throwable $e) {
                $stripeError = 'No fue posible preparar el pago con Stripe. ' . $e->getMessage();
            }
        }

        return view('payments.stripe-simulation', [
            'appointment' => $appointment->loadMissing(['user', 'barber', 'services']),
            'stripePublishableKey' => $publishableKey,
            'stripeClientSecret' => $stripeClientSecret,
            'stripeError' => $stripeError,
        ]);
    }

    public function complete(
        Request $request,
        Appointment $appointment,
        FirestoreAppointmentSync $firestoreSync,
        StripeClient $stripe
    )
    {
        abort_unless($appointment->user_id === Auth::id(), 403);

        if ($appointment->payment_status === 'paid') {
            return redirect()
                ->route('landing')
                ->with('status', 'Esta cita ya estaba pagada y confirmada.');
        }

        $validated = $request->validate([
            'payment_intent_id' => ['required', 'string', 'max:255'],
        ]);

        $expectedAmountInCents = (int) round(((float) $appointment->total_amount) * 100);
        $expectedCurrency = strtolower((string) config('services.stripe.currency', 'mxn'));
        try {
            $intent = $stripe->retrievePaymentIntent($validated['payment_intent_id']);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'payment_intent_id' => 'No se pudo verificar el pago en Stripe. Intenta de nuevo.',
            ]);
        }
        $intentStatus = $intent['status'] ?? null;
        $intentAmount = (int) ($intent['amount_received'] ?? $intent['amount'] ?? 0);
        $intentCurrency = strtolower((string) ($intent['currency'] ?? ''));
        $intentAppointmentId = (string) ($intent['metadata']['appointment_id'] ?? '');
        $latestCharge = $intent['latest_charge'] ?? null;
        $chargeId = is_array($latestCharge)
            ? (string) ($latestCharge['id'] ?? '')
            : (is_string($latestCharge) ? $latestCharge : '');
        $cardBrand = strtoupper((string) data_get($latestCharge, 'payment_method_details.card.brand', 'CARD'));
        $cardLast4 = (string) data_get($latestCharge, 'payment_method_details.card.last4', '');
        $maskedCard = $cardLast4 !== '' ? "{$cardBrand} ****{$cardLast4}" : null;

        if ($intentStatus !== 'succeeded') {
            throw ValidationException::withMessages([
                'payment_intent_id' => 'El pago aun no esta completado en Stripe. Estado: ' . $intentStatus,
            ]);
        }

        if ($intentAmount !== $expectedAmountInCents || $intentCurrency !== $expectedCurrency) {
            throw ValidationException::withMessages([
                'payment_intent_id' => 'El monto o moneda del pago no coincide con la cita.',
            ]);
        }

        if ($intentAppointmentId !== (string) $appointment->id) {
            throw ValidationException::withMessages([
                'payment_intent_id' => 'El pago no corresponde a esta cita.',
            ]);
        }

        $paymentReference = $intent['id'] ?? $validated['payment_intent_id'];
        if ($maskedCard) {
            $paymentReference .= ' | ' . $maskedCard;
        }

        $appointment->update([
            'payment_method' => 'stripe_simulation',
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'confirmed_at' => Carbon::now(),
            'payment_reference' => $paymentReference,
            'payment_capture_id' => $chargeId !== '' ? $chargeId : null,
        ]);
        $firestoreSync->syncPaymentStatus($appointment->fresh());

        return redirect()
            ->route('landing')
            ->with('status', 'Pago con Stripe completado. Tu cita quedo confirmada.');
    }
}
