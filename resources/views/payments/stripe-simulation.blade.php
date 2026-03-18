<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago con Tarjeta - Lienzo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|poppins:300,400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}?v={{ filemtime(public_path('css/styleH.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        .payment-page {
            background: linear-gradient(180deg, #0a0d14 0%, #0f1724 100%);
            min-height: 100vh;
            color: #f5f5f5;
        }

        .payment-page .topbar,
        .payment-page .topbar span,
        .payment-page .topbar a,
        .payment-page .logo__name,
        .payment-page .logo__tag,
        .payment-page .nav__menu a,
        .payment-page .nav__cta {
            color: #111111 !important;
        }

        html[data-theme="dark"] .payment-page .topbar,
        html[data-theme="dark"] .payment-page .topbar span,
        html[data-theme="dark"] .payment-page .topbar a,
        html[data-theme="dark"] .payment-page .logo__name,
        html[data-theme="dark"] .payment-page .logo__tag,
        html[data-theme="dark"] .payment-page .nav__menu a,
        html[data-theme="dark"] .payment-page .nav__cta {
            color: #ffffff !important;
        }

        .payment-hero {
            min-height: 0;
            padding: 24px 16px 42px;
            background: transparent;
        }

        .payment-wrap {
            width: 100%;
            max-width: 620px;
            margin: 34px auto 0;
            background: rgba(10, 10, 10, 0.86);
            border: 1px solid rgba(212, 168, 83, 0.3);
            border-radius: 18px;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(4px);
            padding: 28px;
        }

        .payment-title {
            margin: 0 0 14px;
            color: #d4a853;
            font-family: "Playfair Display", serif;
            font-size: clamp(1.8rem, 2vw, 2.4rem);
            letter-spacing: 0.01em;
        }

        .payment-meta {
            margin: 0 0 8px;
            color: #d7d7d7;
            font-family: "Poppins", sans-serif;
        }

        #card-element {
            margin: 20px 0 18px;
            padding: 14px;
            border: 1px solid rgba(212, 168, 83, 0.28);
            border-radius: 10px;
            background: #fff;
        }

        .pay-btn {
            width: 100%;
            border: 0;
            border-radius: 10px;
            padding: 14px;
            font-weight: 600;
            color: #171717;
            background: linear-gradient(90deg, #d4a853 0%, #e8c27a 100%);
            cursor: pointer;
            transition: transform 0.2s ease, filter 0.2s ease;
        }

        .pay-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.05);
        }

        .pay-btn:disabled {
            cursor: not-allowed;
            filter: grayscale(0.15);
            transform: none;
            opacity: 0.8;
        }

        #mensaje {
            margin-top: 14px;
            min-height: 24px;
            text-align: center;
            font-weight: 600;
            color: #d4a853;
        }

        .error-box {
            margin: 12px 0 14px;
            border-radius: 10px;
            border: 1px solid rgba(248, 113, 113, 0.4);
            background: rgba(127, 29, 29, 0.25);
            color: #fecaca;
            padding: 11px 13px;
            font-size: 0.95rem;
        }

        .payment-links {
            margin-top: 14px;
            text-align: center;
        }

        .payment-links a {
            color: #d4a853;
            text-decoration: none;
            font-weight: 500;
        }

        @media (max-width: 640px) {
            .payment-wrap {
                margin-top: 22px;
                padding: 22px 16px;
            }
        }
    </style>
</head>
<body class="payment-page">
    <div class="topbar">
        <div class="topbar__left">
            <span>Lienzo Barberia</span>
        </div>
        <div class="topbar__right">
            <span>Pago seguro con Stripe</span>
        </div>
    </div>

    <header class="hero payment-hero">
        <nav class="nav">
            <div class="logo">
                <span class="logo__name">JGSTUDIO</span>
                <span class="logo__tag">BARBERSHOP</span>
            </div>
            <ul class="nav__menu">
                <li><a href="{{ route('landing') }}">Inicio</a></li>
                <li><a href="{{ route('appointments.create') }}">Reservar</a></li>
                <li><a href="{{ route('socials.index') }}">Redes</a></li>
            </ul>
            <div class="nav__actions">
                <a class="nav__cta" href="{{ route('landing') }}">Volver al inicio</a>
            </div>
        </nav>

        <form id="payment-form" method="POST" action="{{ route('payments.stripe.simulation.complete', $appointment) }}" class="payment-wrap">
            @csrf
            <h3 class="payment-title">Pagar ${{ number_format((float) $appointment->total_amount, 2) }}</h3>
            <p class="payment-meta">Cita #{{ $appointment->id }} - {{ $appointment->scheduled_at?->format('d/m/Y H:i') }}</p>
            <p class="payment-meta">Cliente: {{ $appointment->user->name ?? 'Sin cliente' }}</p>

            @if (!empty($stripeError))
                <div class="error-box">{{ $stripeError }}</div>
            @endif

            <div id="card-element"></div>
            <input type="hidden" id="payment_intent_id" name="payment_intent_id" value="">
            <button id="submit" type="submit" class="pay-btn" @disabled(!empty($stripeError))>Pagar ahora</button>
            <div id="mensaje"></div>
            <div class="payment-links">
                <a href="{{ route('landing') }}">Cancelar y volver</a>
            </div>
        </form>
    </header>

    <footer class="footer">
        <div class="footer__content">
            <span>JGSTUDIO · Barberia</span>
            <span>© 2026</span>
        </div>
    </footer>

    <script>
        const publishableKey = @json($stripePublishableKey);
        const clientSecret = @json($stripeClientSecret);
        const stripeError = @json($stripeError);
        const form = document.getElementById('payment-form');
        const mensaje = document.getElementById('mensaje');
        const hiddenPaymentIntent = document.getElementById('payment_intent_id');
        const submitBtn = document.getElementById('submit');

        const canUseStripe =
            !stripeError &&
            typeof publishableKey === 'string' &&
            publishableKey.startsWith('pk_') &&
            typeof clientSecret === 'string' &&
            clientSecret.startsWith('pi_');

        if (!canUseStripe) {
            mensaje.style.color = '#fecaca';
            mensaje.innerText = stripeError || 'Stripe no esta listo en este entorno.';
        } else {
            const stripe = Stripe(publishableKey);
            const elements = stripe.elements();
            const card = elements.create('card');
            card.mount('#card-element');

            form.addEventListener('submit', async function (event) {
                event.preventDefault();
                submitBtn.disabled = true;
                mensaje.style.color = '#f3f4f6';
                mensaje.innerText = 'Confirmando pago en Stripe...';

                const result = await stripe.confirmCardPayment(clientSecret, {
                    payment_method: {
                        card,
                        billing_details: {
                            name: @json($appointment->user->name ?? 'Cliente'),
                            email: @json($appointment->user->email ?? null),
                        },
                    },
                });

                if (result.error) {
                    submitBtn.disabled = false;
                    mensaje.style.color = '#fca5a5';
                    mensaje.innerText = result.error.message;
                    return;
                }

                hiddenPaymentIntent.value = result.paymentIntent.id;
                mensaje.style.color = '#bbf7d0';
                mensaje.innerText = 'Pago validado. Guardando confirmacion...';
                form.submit();
            });
        }
    </script>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>






