<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JGSTUDIO - Barbería</title>

    <!-- LogRocket -->
    <script src="https://cdn.logr-in.com/LogRocket.min.js" crossorigin="anonymous"></script>
    <script>window.LogRocket && window.LogRocket.init('my-organitation/pruebas-2-w1hph');</script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|poppins:300,400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}?v={{ filemtime(public_path('css/styleH.css')) }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
</head>
<body>
    <div class="topbar">
        <div class="topbar__left">
            <span>Follow:</span>
            <a href="#" id="social-facebook" aria-label="Facebook" target="_blank" rel="noopener noreferrer">f</a>
            <a href="#" id="social-instagram" aria-label="Instagram" target="_blank" rel="noopener noreferrer">ig</a>
        </div>
      
    </div>

    <header class="hero" id="inicio">
        <nav class="nav">
            <div class="logo">
                <span class="logo__name">JGSTUDIO</span>
                <span class="logo__tag">BARBERSHOP</span>
            </div>
            <ul class="nav__menu">
                <li><a href="#inicio">Home</a></li>
                <li><a href="#contacto">Nosotros</a></li>
                <li><a href="#sesiones">Catálogo</a></li>
                <li><a href="{{ route('socials.index') }}">Redes</a></li>
            </ul>
            <div class="nav__actions">
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Cambiar tema" aria-pressed="false">
                    <span class="theme-toggle__icon" data-theme-icon aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
                            <path d="M20.742 13.045A8.088 8.088 0 0 1 10.955 3.26a1 1 0 0 0-1.129-1.316A10.001 10.001 0 1 0 22.056 14.17a1 1 0 0 0-1.314-1.125z"></path>
                        </svg>
                    </span>
                </button>
                @if (Route::has('login'))
                    @auth
                        @if (auth()->user()?->is_admin)
                            <a class="nav__admin" href="{{ route('admin.dashboard') }}">Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav__logout">Salir</button>
                        </form>
                    @else
                        <a class="nav__link" href="{{ route('login') }}">Iniciar sesión</a>
                        @if (Route::has('register'))
                            <a class="nav__link" href="{{ route('register') }}">Registro</a>
                        @endif
                    @endauth
                @endif
                <a class="nav__cta" href="{{ route('appointments.create') }}">Agendar cita</a>
            </div>
        </nav>
<div class="hero__media">
            <div class="hero__image" style="background-image: url('{{ asset('ImagenesBARBE/images.jpg') }}');"></div>
            <div class="hero__image" style="background-image: url('{{ asset('ImagenesBARBE/imagen2.jpg') }}');"></div>
            <div class="hero__image" style="background-image: url('{{ asset('ImagenesBARBE/image3.jpg') }}');"></div>
        </div>
        <div class="hero__text">
            <h1>Déjate consentir por nuestros barberos</h1>
            <p>Estilo clásico, precisión moderna. Reserva tu cita en minutos y vive la experiencia JGSTUDIO.</p>
            <a class="btn-primary" href="{{ route('appointments.create') }}">Agenda tu cita</a>
        </div>
    </header>

    <section class="section section--light" id="sesiones">
        <div class="section__heading">
            <h2>Variedad de cortes</h2>
            <span class="section__line"></span>
        </div>
        <div class="cut-grid">
            @php
                $cuts = [
                    ['image' => 'ImagenesBARBE/corte1.jpg', 'tag' => 'Minimal', 'name' => 'Buzz moderno', 'description' => 'Corte corto uniforme y limpio.', 'price' => 100,],
                    ['image' => 'ImagenesBARBE/corte2.jpg', 'tag' => 'Clásico', 'name' => 'Corte clásico', 'description' => 'Elegancia atemporal con volumen controlado.', 'price' => 110,],
                    ['image' => 'ImagenesBARBE/corte3.jpg', 'tag' => 'Textura', 'name' => 'Crop texturizado', 'description' => 'Capas cortas y textura definida.', 'price' => 120,],
                    ['image' => 'ImagenesBARBE/corte4.jpg', 'tag' => 'Fade', 'name' => 'Fade bajo', 'description' => 'Desvanecido suave con acabado natural.', 'price' => 115,],
                    ['image' => 'ImagenesBARBE/corte5.jpg', 'tag' => 'Fade', 'name' => 'Fade medio', 'description' => 'Transición media con líneas limpias.', 'price' => 125,],
                    ['image' => 'ImagenesBARBE/corte6.jpg', 'tag' => 'Volumen', 'name' => 'Pompadour', 'description' => 'Volumen frontal con perfil definido.', 'price' => 130,],
                    ['image' => 'ImagenesBARBE/corte7.jpg', 'tag' => 'Clásico', 'name' => 'Side part', 'description' => 'Partido lateral elegante y versátil.', 'price' => 110,],
                    ['image' => 'ImagenesBARBE/corte8.jpg', 'tag' => 'Contraste', 'name' => 'Undercut', 'description' => 'Laterales cortos con parte superior marcada.', 'price' => 140,],
                    ['image' => 'ImagenesBARBE/corte9.jpg', 'tag' => 'Moderno', 'name' => 'French crop', 'description' => 'Flequillo corto y textura frontal.', 'price' => 120,],
                    ['image' => 'ImagenesBARBE/corte10.jpg', 'tag' => 'Clásico', 'name' => 'Ivy league', 'description' => 'Acabado sobrio con estilo ejecutivo.', 'price' => 135,],
                ];
            @endphp

            @foreach ($cuts as $cut)
                <article class="cut-card">
                    <div class="cut-card__image" style="background-image: url('{{ asset($cut['image']) }}');"></div>
                    <div class="cut-card__body">
                        <span class="cut-card__tag">{{ $cut['tag'] }}</span>
                        <h3>{{ $cut['name'] }}</h3>
                        <p>{{ $cut['description'] }}</p>
                        <div class="cut-card__footer">
                            <span class="cut-card__price">${{ number_format($cut['price'], 2) }}</span>
                            <a href="{{ route('appointments.create', ['haircut' => \Illuminate\Support\Str::slug($cut['name'])]) }}" class="cut-card__cta">
                                Reservar
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
<section class="section section--accent" id="contacto">
        <div class="section__heading">
            <h2>Quiénes somos</h2>
            <span class="section__line section__line--light"></span>
        </div>

        <div class="about-grid-home">
            <article class="contact-card">
                <h3>Nuestra esencia</h3>
                <p>En Lienzo rescatamos el arte de la barbería clásica y lo llevamos a una experiencia moderna. Cuidamos cada detalle: diagnóstico, estilo y acabado.</p>
                <p>Sumamos tradición, higiene impecable y productos premium para que cada visita sea un ritual de confianza y comodidad.</p>
                <p>Espuma caliente, toalla tibia y precisión en cada línea: ese es nuestro sello.</p>
            </article>

            <article class="contact-card">
                <h3>Menú</h3>
                <ul class="about-list">
                    <li><a href="#inicio">Inicio</a></li>
                    <li><a href="{{ route('appointments.create') }}">Haz una cita</a></li>
                    <li><a href="#sesiones">Catálogo</a></li>
                </ul>
            </article>

            <article class="contact-card">
                <h3>Contáctanos</h3>
                <ul class="about-list">
                    <li>Teléfono para citas: 55 5510 4500</li>
                    <li><a href="https://www.whatsapp.com/?lang=es">Whatsapp: 55 5510 4500</a></li>
                    <li><a href="mailto:contacto@lienzo.mx">contacto@lienzo.mx</a></li>
                </ul>
            </article>
        </div>

        <div class="about-map-wrap">
            <article class="contact-card">
                <h3>Nos ubicamos en</h3>
                <p>C. Lazaro Cardenas, 93628 Puntilla Aldama, Ver.</p>
                <div id="geo-map" aria-label="Mapa de ubicación"></div>
            </article>
        </div>

        <div class="about-socials" aria-label="Redes sociales">
            <a href="https://www.facebook.com/?locale=es_LA" aria-label="Facebook">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                    <path d="M14 8.6V7c0-.8.3-1.2 1.1-1.2H17V3h-2.6C11.8 3 10 4.7 10 7v1.6H8v2.8h2V21h3.1v-9.6H16l.4-2.8H13.1z"/>
                </svg>
            </a>
            <a href="https://x.com/?lang=es" id="social-x" aria-label="X">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                    <path d="M17.2 2h3.3l-7.2 8.2 8.5 11.8h-6.7l-5.2-6.8L4 22H.7l7.7-8.8L.2 2h6.9l4.7 6.2L17.2 2zm-1.2 18h1.8L7.2 4H5.3l10.7 16z"/>
                </svg>
            </a>
            <a href="https://www.instagram.com/" aria-label="Instagram">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                    <path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm10 2H7a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3zm-5 3.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 0 1 12 7.5zm0 2A2.5 2.5 0 1 0 14.5 12 2.5 2.5 0 0 0 12 9.5zm5.3-2.7a1 1 0 1 1-1 1 1 1 0 0 1 1-1z"/>
                </svg>
            </a>
            <a href="https://www.whatsapp.com/?lang=es" id="social-whatsapp" aria-label="Whatsapp">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                    <path d="M12 2a10 10 0 0 0-8.5 15.4L2 22l4.8-1.5A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-2.9.9.9-2.8-.2-.3A8 8 0 1 1 12 20zm4.2-5.4c-.2-.1-1.2-.6-1.4-.7-.2-.1-.3-.1-.5.1-.1.2-.6.7-.7.9-.1.2-.2.2-.4.1-.2-.1-.9-.3-1.7-1-.7-.6-1-1.4-1.1-1.6-.1-.2 0-.3.1-.4l.4-.4c.1-.1.1-.2.2-.3.1-.1.1-.2 0-.4-.1-.1-.5-1.3-.7-1.7-.2-.5-.4-.4-.5-.4h-.4c-.1 0-.3 0-.4.2-.1.2-.6.6-.6 1.5s.6 1.7.7 1.8c.1.1 1.2 1.9 3 2.7 1.7.7 1.7.5 2 .5.3 0 1-.4 1.2-.8.2-.4.2-.8.1-.9-.1-.1-.2-.1-.4-.2z"/>
                </svg>
            </a>
        </div>

    </section>

    <footer class="footer">
        <div class="footer__content">
            <span>JGSTUDIO · Barberia</span>
            <span>Año 2026</span>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="{{ asset('js/social-media.js') }}"></script>
    <script>
        // Inicializar mapa
        const mapContainer = document.getElementById('geo-map');
        if (mapContainer && window.L) {
            const map = L.map('geo-map').setView([20.1914167, -96.9093521], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);
            L.marker([20.1914167, -96.9093521]).addTo(map);
            setTimeout(() => map.invalidateSize(), 200);
        }

        // Cargar datos de redes sociales (funcionn legacy)
        loadSocialMediaApi('{{ url('/api/redes-sociales') }}', 'social-api-list', 'social-api-updated');
    </script>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>


























