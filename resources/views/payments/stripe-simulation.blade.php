<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador de Pago - Stripe</title>
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            padding: 40px 16px;
            background-color: #f7f9fc;
        }
        #payment-form {
            width: 100%;
            max-width: 460px;
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        #card-element {
            margin-bottom: 20px;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            background: #fff;
        }
        .meta {
            margin: 0 0 8px;
            color: #4b5563;
            font-size: 0.95rem;
        }
        button {
            width: 100%;
            background: #5469d4;
            color: #fff;
            border: 0;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #334195;
        }
        #mensaje {
            margin-top: 16px;
            color: #166534;
            font-weight: 600;
            text-align: center;
            min-height: 22px;
        }
        .back {
            margin-top: 12px;
            text-align: center;
            font-size: 0.92rem;
        }
        .back a { color: #334195; text-decoration: none; }
    </style>
</head>
<body>
    <form id="payment-form" method="POST" action="{{ route('payments.stripe.simulation.complete', $appointment) }}">
        @csrf
        <h3>Pagar ${{ number_format((float) $appointment->total_amount, 2) }} (Simulacion)</h3>
        <p class="meta">Cita #{{ $appointment->id }} · {{ $appointment->scheduled_at?->format('d/m/Y H:i') }}</p>
        <p class="meta">Cliente: {{ $appointment->user->name ?? 'Sin cliente' }}</p>

        <div id="card-element"></div>
        <input type="hidden" id="stripe_token" name="stripe_token" value="">
        <button id="submit" type="submit">Pagar ahora</button>
        <div id="mensaje"></div>
        <div class="back">
            <a href="{{ route('appointments.create') }}">Cancelar y volver</a>
        </div>
    </form>

    <script>
        const publishableKey = @json($stripePublishableKey);
        const form = document.getElementById('payment-form');
        const mensaje = document.getElementById('mensaje');
        const hiddenToken = document.getElementById('stripe_token');
        const submitBtn = document.getElementById('submit');
        const hasUsableKey =
            typeof publishableKey === 'string' &&
            publishableKey.startsWith('pk_') &&
            !publishableKey.includes('REPLACE_WITH_YOUR_KEY');

        // Si no hay llave pública, se mantiene simulación local para no bloquear el flujo.
        if (!hasUsableKey) {
            form.addEventListener('submit', function () {
                hiddenToken.value = 'sim_no_key_' + Date.now();
            });
            mensaje.style.color = '#92400e';
            mensaje.innerText = 'Simulacion activa sin llave publica Stripe valida.';
        } else {
            const stripe = Stripe(publishableKey);
            const elements = stripe.elements();
            const card = elements.create('card');
            card.mount('#card-element');

            form.addEventListener('submit', async function (event) {
                event.preventDefault();
                submitBtn.disabled = true;
                mensaje.style.color = '#1f2937';
                mensaje.innerText = 'Validando tarjeta de prueba...';

                const result = await stripe.createToken(card);
                if (result.error) {
                    submitBtn.disabled = false;
                    mensaje.style.color = '#b91c1c';
                    mensaje.innerText = result.error.message;
                    return;
                }

                hiddenToken.value = result.token.id;
                mensaje.style.color = '#166534';
                mensaje.innerText = 'Tarjeta validada. Confirmando pago simulado...';
                form.submit();
            });
        }
    </script>
</body>
</html>
