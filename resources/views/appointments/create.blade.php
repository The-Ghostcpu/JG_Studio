<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservar cita - {{ config('app.name', 'Lienzo') }}</title>

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}?v={{ filemtime(public_path('css/styleH.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
</head>
<body class="booking-page">
    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar__left">
            <span>Follow:</span>
            <a href="https://www.facebook.com/?locale=es_LA" aria-label="Facebook" target="_blank" rel="noopener noreferrer">f</a>
            <a href="https://www.instagram.com/" aria-label="Instagram" target="_blank" rel="noopener noreferrer">ig</a>
        </div>
        <div class="topbar__right">
            <span>t: (55) 52.04.68.24</span>
            <span>wh: (55) 13.89.43.44</span>
        </div>
    </div>

    <!-- Header -->
    <header class="booking-header">
        <a href="{{ route('landing') }}" class="booking-logo">
            <span class="logo__name">JGSTUDIO</span>
            <span class="logo__tag">BARBERSHOP</span>
        </a>
        <a href="{{ route('landing') }}" class="back-link">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Volver al inicio
        </a>
    </header>

    <!-- Main Content -->
    <main class="booking-main">
        <div class="booking-container">
            <div class="booking-card">
                <!-- Header -->
                <div class="booking-card__header">
                    <h1>Reserva tu cita</h1>
                    <p>Elige tu corte, selecciona fecha y hora. Te enviaremos confirmación por email.</p>
                </div>

                <!-- Alerts -->
                @if (session('status'))
                    <div class="alert alert--success">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert--error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($services->isEmpty())
                    <div class="alert alert--warning">
                        No hay servicios activos disponibles. Por favor, intenta más tarde.
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('appointments.store') }}" class="booking-form">
                    @csrf
                    <input type="hidden" name="barber_id" value="1">

                    <!-- Haircut Selection -->
                    <section class="form-section">
                        <h2 class="form-section__title">
                            <span class="form-section__icon"><i class="fa-solid fa-scissors"></i></span>
                            Elige tu corte
                        </h2>
                        @php
                            $preferredHaircutSlug = request('haircut');
                            $preferredHaircutId = null;
                            if ($preferredHaircutSlug && $haircuts) {
                                $matched = $haircuts->first(function ($haircut) use ($preferredHaircutSlug) {
                                    return \Illuminate\Support\Str::slug($haircut->name) === $preferredHaircutSlug;
                                });
                                $preferredHaircutId = $matched?->id;
                            }
                        @endphp
                        <div class="haircut-grid">
                            @forelse ($haircuts ?? [] as $haircut)
                                <label class="haircut-option">
                                    <input type="radio" name="haircut_id" value="{{ $haircut->id }}" @checked(old('haircut_id', $preferredHaircutId) == $haircut->id)>
                                    <div class="haircut-option__content">
                                        <span class="haircut-option__name">{{ $haircut->name }}</span>
                                        <span class="haircut-option__tag">{{ $haircut->style }}</span>
                                        <span class="haircut-option__price">${{ number_format($haircut->price ?? 0, 2) }}</span>
                                    </div>
                                </label>
                            @empty
                                <p class="no-items">No hay cortes disponibles.</p>
                            @endforelse
                        </div>
                    </section>

                    <!-- Date & Time -->
                    <section class="form-section">
                        <h2 class="form-section__title">
                            <span class="form-section__icon"><i class="fa-regular fa-calendar"></i></span>
                            Fecha y hora
                        </h2>
                        <div class="form-group">
                            <input type="datetime-local" 
                                   id="scheduled_at" 
                                   name="scheduled_at" 
                                   value="{{ old('scheduled_at') }}" 
                                   required
                                   min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
                        </div>
                    </section>

                    <!-- Payment Method -->
                    <section class="form-section">
                        <h2 class="form-section__title">
                            <span class="form-section__icon"><i class="fa-regular fa-credit-card"></i></span>
                            Método de pago
                        </h2>
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="paypal" @checked(old('payment_method') === 'paypal' || !old('payment_method'))>
                                <div class="payment-option__content">
                                    <span class="payment-option__icon"><i class="fa-brands fa-paypal"></i></span>
                                    <span class="payment-option__name">PayPal</span>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="stripe_simulation" @checked(old('payment_method') === 'stripe_simulation')>
                                <div class="payment-option__content">
                                    <span class="payment-option__icon"><i class="fa-regular fa-credit-card"></i></span>
                                    <span class="payment-option__name">Tarjeta (Stripe)</span>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method') === 'bank_transfer')>
                                <div class="payment-option__content">
                                    <span class="payment-option__icon"><i class="fa-solid fa-building-columns"></i></span>
                                    <span class="payment-option__name">Transferencia</span>
                                </div>
                            </label>
                        </div>
                        
                        <div class="payment-info">
                            <p>PayPal te redirige al checkout oficial. Tarjeta (Stripe) abre un checkout seguro para confirmar el cobro en línea. Con transferencia bancaria, tu cita quedarÁ pendiente hasta recibir el comprobante.</p>
                        </div>

                        <div class="bank-details">
                            <h4>Datos para transferencia</h4>
                            <p><strong>Banco:</strong> Mercado Pago</p>
                            <p><strong>Titular:</strong> Lienzo Barbería</p>
                            <p><strong>CLABE:</strong> 1234 5678 9012 3456</p>
                            <p><strong>Referencia:</strong> CITA-FECHA</p>
                        </div>
                    </section>

                    <!-- Notes -->
                    <section class="form-section">
                        <h2 class="form-section__title">
                            <span class="form-section__icon"><i class="fa-regular fa-note-sticky"></i></span>
                            Notas adicionales <span class="optional">(opcional)</span>
                        </h2>
                        <div class="form-group">
                            <textarea id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Alguna instrucción especial para tu corte...">{{ old('notes') }}</textarea>
                        </div>
                    </section>

                    <!-- Submit -->
                    <button type="submit" class="btn-booking" @disabled($haircuts->isEmpty())>
                        Confirmar cita
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer__content">
            <span>JGSTUDIO · Barbería</span>
            <span>© 2026</span>
        </div>
    </footer>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>








