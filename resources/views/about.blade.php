<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acerca de nosotros | {{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|poppins:300,400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}">
   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <style>
        :root {
            --paper: #f2f0ee;
            --ink: #3d3a35;
            --muted: #6b645b;
            --line: #d6d0c7;
            --accent: #a88f5e;
            --accent-dark: #7c6a45;
        }

        body {
            background: var(--paper);
            color: var(--ink);
        }

        .about-shell {
            min-height: 100vh;
            padding: 90px 7vw 70px;
            display: grid;
            gap: 36px;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.7fr 0.9fr;
            gap: 48px;
            align-items: start;
        }

        .about-title {
            font-family: "Playfair Display", serif;
            font-size: 0.9rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            margin-bottom: 18px;
            color: var(--muted);
        }

        .about-copy {
            line-height: 1.8;
            font-size: 1.05rem;
            color: #4a443d;
        }

        .menu-list,
        .contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 12px;
        }

        .menu-list a,
        .contact-list a {
            color: var(--muted);
            text-decoration: none;
            font-weight: 500;
        }

        .menu-list a:hover,
        .contact-list a:hover {
            color: var(--ink);
        }

        .divider {
            width: 100%;
            height: 1px;
            background: var(--line);
            margin: 12px 0 24px;
        }

        .about-footer {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            align-items: center;
        }

        .socials {
            display: flex;
            gap: 18px;
            align-items: center;
        }

        .socials a {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            border: 1px solid var(--line);
            color: var(--muted);
            text-decoration: none;
        }

        .api-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
        }

        .api-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 16px;
            display: grid;
            gap: 10px;
        }

        .api-card__icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: rgba(168, 143, 94, 0.12);
            color: var(--accent-dark);
        }

        .api-card__title {
            font-weight: 600;
        }

        .geo-box {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 16px;
            display: grid;
            gap: 8px;
        }

        .geo-button {
            border: none;
            border-radius: 999px;
            padding: 10px 16px;
            background: var(--accent);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            width: max-content;
        }

        .geo-controls {
            display: grid;
            gap: 8px;
        }

        .geo-input {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 8px 12px;
            font-size: 0.9rem;
            font-family: "Poppins", sans-serif;
        }

        .tiny {
            font-size: 0.85rem;
            color: var(--muted);
        }

        /* Contenedor del mapa */
        #geo-map {
            width: 100%;
            height: 320px;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--line);
            background: #f7f5f2;
        }

        @media (max-width: 980px) {
            .about-grid {
                grid-template-columns: 1fr;
            }
            .about-footer {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
</head>
<body>
    <section class="about-shell">
        <!-- Sección principal tipo "Quiénes somos", inspirada en el diseño de referencia -->
        <div class="about-grid">
            <div>
                <div class="about-title">QUIÉNES SOMOS</div>
                <div class="about-copy">
                    <p>En Lienzo rescatamos el arte de la barber&iacute;a cl&aacute;sica y lo llevamos a una experiencia moderna. Cuidamos cada detalle: diagn&oacute;stico, estilo y acabado.</p>
                    <p>Sumamos tradici&oacute;n, higiene impecable y productos premium para que cada visita sea un ritual de confianza y comodidad.</p>
                    <p>Espuma caliente, toalla tibia y precis&oacute;n en cada l&iacute;nea: ese es nuestro sello.</p>
                </div>
            </div>

            <div>
                <div class="about-title">MENÚ</div>
                <ul class="menu-list">
                    <li><a href="{{ url('/#inicio') }}">Inicio</a></li>
                    <li><a href="{{ route('appointments.create') }}">Haz una cita</a></li>
                    <li><a href="{{ url('/#precios') }}">Sucursales</a></li>
                    <li><a href="{{ url('/#contacto') }}">Tienda</a></li>
                </ul>
            </div>

            <div>
                <div class="about-title">CONTACTANOS</div>
                <ul class="contact-list">
                    <li>Tel&eacute;fono para citas: 55 5510 4500</li>
                    <li><a href="https://www.whatsapp.com/?lang=es">Whatsapp: 55 5510 4500</a></li>
                    <li><a href="mailto:contacto@lienzo.mx">contacto@lienzo.mx</a></li>
                </ul>
            </div>
        </div>

        <div class="divider"></div>

        <!-- APIs integradas: geolocalizacion + apps con iconos -->


            <div>
                <!-- BLOQUE DE MAPA + API -->
                <div class="about-title">NOS UBICAMOS EN</div>
                <div class="geo-box">
                    <div class="api-card__title">C. Lazaro Cardenas, 93628 Puntilla Aldama, Ver.</div>
                    <!-- Contenedor del mapa -->
                    <div id="geo-map" aria-label="Mapa de ubicaci&oacute;n"></div>
                    <!-- Resultados de SerpApi -->
                    <div id="geo-results" class="tiny"></div>
                </div>
            </div>
        </div>

        <div class="divider"></div>

        <div class="socials" aria-label="Redes sociales">
            <a href="https://www.facebook.com/?locale=es_LA" aria-label="Facebook">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                    <path d="M14 8.6V7c0-.8.3-1.2 1.1-1.2H17V3h-2.6C11.8 3 10 4.7 10 7v1.6H8v2.8h2V21h3.1v-9.6H16l.4-2.8H13.1z"/>
                </svg>
            </a>
            <a href="https://x.com/?lang=es" aria-label="X">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                    <path d="M17.2 2h3.3l-7.2 8.2 8.5 11.8h-6.7l-5.2-6.8L4 22H.7l7.7-8.8L.2 2h6.9l4.7 6.2L17.2 2zm-1.2 18h1.8L7.2 4H5.3l10.7 16z"/>
                </svg>
            </a>
            <a href="https://www.instagram.com/" aria-label="Instagram">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                    <path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm10 2H7a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3zm-5 3.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 0 1 12 7.5zm0 2A2.5 2.5 0 1 0 14.5 12 2.5 2.5 0 0 0 12 9.5zm5.3-2.7a1 1 0 1 1-1 1 1 1 0 0 1 1-1z"/>
                </svg>
            </a>
            <a href="https://www.whatsapp.com/?lang=es" aria-label="Whatsapp">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                    <path d="M12 2a10 10 0 0 0-8.5 15.4L2 22l4.8-1.5A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-2.9.9.9-2.8-.2-.3A8 8 0 1 1 12 20zm4.2-5.4c-.2-.1-1.2-.6-1.4-.7-.2-.1-.3-.1-.5.1-.1.2-.6.7-.7.9-.1.2-.2.2-.4.1-.2-.1-.9-.3-1.7-1-.7-.6-1-1.4-1.1-1.6-.1-.2 0-.3.1-.4l.4-.4c.1-.1.1-.2.2-.3.1-.1.1-.2 0-.4-.1-.1-.5-1.3-.7-1.7-.2-.5-.4-.4-.5-.4h-.4c-.1 0-.3 0-.4.2-.1.2-.6.6-.6 1.5s.6 1.7.7 1.8c.1.1 1.2 1.9 3 2.7 1.7.7 1.7.5 2 .5.3 0 1-.4 1.2-.8.2-.4.2-.8.1-.9-.1-.1-.2-.1-.4-.2z"/>
                </svg>
            </a>
        </div>
    </section>

 
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
     
        const geoResults = document.getElementById('geo-results');

        if (!window.L) {
            console.warn('No se pudo cargar Leaflet. Revisa tu conexi\u00f3n o bloqueador.');
        }

        const map = window.L ? L.map('geo-map').setView([20.1914167, -96.9093521], 15) : null;
        if (map) {
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);
        }

        const markersLayer = map ? L.layerGroup().addTo(map) : null;

        function setResults(items) {
            if (!geoResults) return;
            geoResults.innerHTML = items;
        }

        function renderPlaces(places) {
            if (!map || !markersLayer) return;
            markersLayer.clearLayers();
            const rows = [];

            places.forEach((place) => {
                const name = place.title || 'Sin nombre';
                const address = place.address || '';
                const rating = place.rating ? `\u2605 ${place.rating}` : 'Sin rating';
                const coords = place.gps_coordinates;

                rows.push(`<div><strong>${name}</strong> - ${rating}<br>${address}</div>`);

                if (coords && coords.latitude && coords.longitude) {
                    L.marker([coords.latitude, coords.longitude])
                        .addTo(markersLayer)
                        .bindPopup(`<strong>${name}</strong><br>${address}`);
                }
            });

            if (rows.length) {
                setResults(rows.join('<div class="divider"></div>'));
            } else {
                setResults('<div>No se encontraron resultados.</div>');
            }
        }

        
        const serpApiUrl = "{{ url('/serpapi/local') }}";

     
        async function fetchPlaces() {
            const q = 'barberia';
            const location = 'C. L\u00e1zaro C\u00e1rdenas, 93628 Puntilla Aldama, Ver.';

            setResults('');

            try {
                const params = new URLSearchParams({ q, location, hl: 'es', gl: 'mx' });
                const response = await fetch(`${serpApiUrl}?${params.toString()}`);
                const data = await response.json();

                if (!response.ok || data.error) {
                    return;
                }

                const places = data.local_results || [];
                renderPlaces(places);
            } catch (error) {
            }
        }

        fetchPlaces();

        if (map) {
            setTimeout(() => map.invalidateSize(), 200);
        }
    </script>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>








