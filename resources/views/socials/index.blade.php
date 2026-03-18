<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Siguenos en nuestras redes sociales - Lienzo Barberia">
    <title>Redes sociales - Lienzo Barberia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}?v={{ filemtime(public_path('css/styleH.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/socials.css') }}?v={{ filemtime(public_path('css/socials.css')) }}">

    <style>
        :root {
            --feed-title-ig: #a97741;
            --feed-title-yt: #c7362f;
            --feed-subtitle: #6f6658;
            --feed-card-bg: rgba(255, 255, 255, 0.9);
            --feed-card-text: #1f1c17;
            --feed-card-muted: #6f6658;
            --feed-card-soft: #8a7f71;
            --feed-ig-border: rgba(169, 119, 65, 0.3);
            --feed-yt-border: rgba(199, 54, 47, 0.28);
            --feed-action-border: rgba(169, 119, 65, 0.2);
            --feed-action-hover: rgba(169, 119, 65, 0.12);
            --feed-empty-bg: rgba(255, 255, 255, 0.65);
            --feed-player-bg: #0f0f0f;
            --feed-thumb-bg: linear-gradient(140deg, #242424, #101010);
            --feed-yt-link: #c7362f;
        }

        html[data-theme="dark"] {
            --feed-title-ig: #d4a853;
            --feed-title-yt: #ff3b30;
            --feed-subtitle: #aaa;
            --feed-card-bg: rgba(255,255,255,0.06);
            --feed-card-text: #fff;
            --feed-card-muted: #ccc;
            --feed-card-soft: #888;
            --feed-ig-border: rgba(212,168,83,0.2);
            --feed-yt-border: rgba(255,59,48,0.28);
            --feed-action-border: rgba(255,255,255,0.1);
            --feed-action-hover: rgba(255,255,255,0.08);
            --feed-empty-bg: rgba(255,255,255,0.04);
            --feed-player-bg: #0f0f0f;
            --feed-thumb-bg: linear-gradient(140deg, #0f0f0f, #1e1e1e);
            --feed-yt-link: #ff8b84;
        }

        body, button, input, textarea, select {
            font-family: 'Poppins', sans-serif !important;
        }

        .ig-section-title,
        .yt-section-title {
            font-family: Arial, sans-serif;
            font-size: 2rem;
            margin-bottom: 8px;
        }
        .ig-section-title { color: var(--feed-title-ig); }
        .yt-section-title { color: var(--feed-title-yt); }

        .ig-section-subtitle,
        .yt-section-subtitle {
            color: var(--feed-subtitle);
            font-size: 1rem;
            margin-bottom: 22px;
        }

        .ig-feed-grid,
        .yt-feed-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .ig-card,
        .yt-card {
            background: var(--feed-card-bg);
            border-radius: 14px;
            overflow: hidden;
            color: var(--feed-card-text);
        }

        .ig-card {
            border: 1px solid var(--feed-ig-border);
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .ig-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.4);
            border-color: #d4a853;
        }

        .ig-card img,
        .ig-card .ig-placeholder {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }
        .ig-card .ig-placeholder {
            background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #fff;
        }

        .ig-card-body { padding: 16px; }
        .ig-card-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .ig-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: #fff;
            flex-shrink: 0;
        }
        .ig-author {
            font-weight: 600;
            font-size: 0.85rem;
            color: #d4a853;
        }
        .ig-date {
            font-size: 0.75rem;
            color: var(--feed-card-soft);
        }
        .ig-badge {
            margin-left: auto;
            font-size: 0.65rem;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 600;
        }
        .ig-caption {
            font-size: 0.88rem;
            color: var(--feed-card-muted);
            line-height: 1.5;
            margin-bottom: 14px;
            min-height: 40px;
        }
        .ig-actions {
            display: flex;
            border-top: 1px solid var(--feed-action-border);
            padding-top: 10px;
            gap: 4px;
        }
        .ig-btn {
            flex: 1;
            background: transparent;
            border: none;
            color: var(--feed-card-soft);
            font-size: 0.82rem;
            font-weight: 600;
            padding: 6px 4px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            text-decoration: none;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        .ig-btn:hover {
            background: var(--feed-action-hover);
            color: #d4a853;
        }

        .ig-empty {
            text-align: center;
            color: var(--feed-card-soft);
            padding: 40px 20px;
            background: var(--feed-empty-bg);
            border-radius: 14px;
            border: 1px dashed rgba(212,168,83,0.3);
        }
        .ig-empty i {
            font-size: 3rem;
            color: #d4a853;
            margin-bottom: 12px;
            display: block;
        }
        .ig-loader {
            text-align: center;
            padding: 40px 20px;
            color: var(--feed-subtitle);
        }

        .yt-player-shell {
            border: 1px solid var(--feed-yt-border);
            border-radius: 14px;
            overflow: hidden;
            background: var(--feed-player-bg);
            margin-bottom: 14px;
        }
        .yt-inline-player {
            width: 100%;
            aspect-ratio: 16 / 9;
            border: 0;
            display: block;
            background: #000;
        }
        .yt-now-playing {
            color: var(--feed-card-muted);
            font-size: 0.9rem;
            margin-bottom: 16px;
        }

        .yt-card {
            border: 1px solid var(--feed-yt-border);
            transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
            text-decoration: none;
            display: block;
        }
        .yt-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.4);
            border-color: #ff3b30;
        }
        .yt-card-btn {
            width: 100%;
            border: none;
            padding: 0;
            text-align: left;
            cursor: pointer;
            background: transparent;
        }
        .yt-card-btn.active {
            border-color: #ff3b30;
            box-shadow: 0 0 0 2px rgba(255,59,48,0.28);
        }
        .yt-thumb {
            height: 170px;
            background: var(--feed-thumb-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff3b30;
            font-size: 3rem;
            position: relative;
        }
        .yt-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .yt-duration {
            position: absolute;
            right: 10px;
            bottom: 10px;
            background: rgba(0,0,0,0.85);
            color: #fff;
            font-size: 0.72rem;
            border-radius: 5px;
            padding: 2px 7px;
            font-weight: 600;
        }
        .yt-body { padding: 14px; }
        .yt-title {
            margin: 0 0 8px;
            color: var(--feed-card-text);
            font-size: 0.95rem;
            line-height: 1.45;
            font-weight: 600;
            min-height: 44px;
        }
        .yt-meta {
            color: var(--feed-card-soft);
            font-size: 0.8rem;
            margin: 0;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Siguenos en redes</h1>
            <p>Conecta con Lienzo Barberia en todas nuestras plataformas</p>
        </header>

        <div class="social-grid">
            @forelse($socials as $social)
                <a href="{{ $social['url'] }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="social-card {{ $social['icon'] }}"
                   aria-label="Visitar {{ $social['name'] }}">
                    <span class="social-icon">
                        @switch($social['icon'])
                            @case('facebook')  <i class="fa-brands fa-facebook-f"></i> @break
                            @case('instagram') <i class="fa-brands fa-instagram"></i> @break
                            @case('youtube')   <i class="fa-brands fa-youtube"></i> @break
                            @case('twitter')   <i class="fa-brands fa-x-twitter"></i> @break
                            @case('whatsapp')  <i class="fa-brands fa-whatsapp"></i> @break
                            @default           <i class="fa-solid fa-share-nodes"></i>
                        @endswitch
                    </span>
                    <h3>{{ $social['name'] }}</h3>
                    <p class="username">{{ $social['username'] }}</p>
                    <span class="visit-btn">Visitar</span>
                </a>
            @empty
                <p class="no-socials">No hay redes sociales configuradas.</p>
            @endforelse
        </div>

        <div class="mt-2 mb-4">
            <h2 class="ig-section-title">
                <i class="fa-brands fa-instagram me-2"></i>Ultimas publicaciones
            </h2>
            <p class="ig-section-subtitle" id="ig-profile-info">
                <span class="spinner-grow spinner-grow-sm text-warning me-1" role="status"></span>
                Obteniendo perfil...
            </p>

            <div id="ig-feed-container">
                <div class="ig-loader" id="ig-loader">
                    <div class="spinner-border text-warning" role="status" style="width:2rem;height:2rem;"></div>
                    <p class="mt-2">Cargando publicaciones...</p>
                </div>
            </div>
        </div>

        <div class="mt-2 mb-4">
            <h2 class="yt-section-title">
                <i class="fa-brands fa-youtube me-2"></i>Videos del canal
            </h2>
            <p class="yt-section-subtitle">
                {{ $youtubeFeed['channel_title'] ?? 'Canal de YouTube' }}
                @if(!empty($youtubeFeed['channel_url']))
                    - <a href="{{ $youtubeFeed['channel_url'] }}" target="_blank" rel="noopener noreferrer" style="color:var(--feed-yt-link);text-decoration:none;">Abrir canal</a>
                @endif
            </p>

            @php
                $firstVideo = $youtubeFeed['videos'][0] ?? null;
            @endphp

            @if($firstVideo)
                <div class="yt-player-shell">
                    <iframe
                        id="yt-inline-player"
                        class="yt-inline-player"
                        src="https://www.youtube.com/embed/{{ $firstVideo['video_id'] }}?rel=0"
                        title="Reproductor de YouTube"
                        loading="lazy"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen>
                    </iframe>
                </div>
                <p id="yt-now-playing" class="yt-now-playing">Reproduciendo: {{ $firstVideo['title'] ?? 'Video' }}</p>
            @endif

            <div class="yt-feed-grid">
                @forelse(($youtubeFeed['videos'] ?? []) as $video)
                    <button
                        type="button"
                        class="yt-card yt-card-btn yt-video-trigger"
                        data-video-id="{{ $video['video_id'] ?? '' }}"
                        data-video-title="{{ $video['title'] ?? 'Video' }}"
                        aria-label="Reproducir {{ $video['title'] ?? 'video' }}">
                        <div class="yt-thumb">
                            @if(!empty($video['thumbnail']))
                                <img src="{{ $video['thumbnail'] }}" alt="Miniatura de {{ $video['title'] ?? 'video' }}" loading="lazy">
                            @else
                                <i class="fa-brands fa-youtube"></i>
                            @endif
                            <span class="yt-duration">{{ $video['duration'] ?? '--:--' }}</span>
                        </div>
                        <div class="yt-body">
                            <h3 class="yt-title">{{ $video['title'] ?? 'Video sin titulo' }}</h3>
                            <p class="yt-meta">{{ $video['views'] ?? 'Sin vistas' }} - {{ $video['published_at'] ?? 'Sin fecha' }}</p>
                        </div>
                    </button>
                @empty
                    <div class="ig-empty">
                        <i class="fa-brands fa-youtube"></i>
                        <p>No hay videos de YouTube disponibles.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <footer class="updated-info">
            <p>Ultima actualizacion: {{ $updatedAt }}</p>
            <a href="{{ route('landing') }}" class="back-link">Volver al inicio</a>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function () {
        const ACCESS_TOKEN = '{{ $instagramToken }}';
        const LIMIT = 6;
        const container = document.getElementById('ig-feed-container');
        const loader = document.getElementById('ig-loader');

        function formatDate(iso) {
            if (!iso) return '';
            return new Date(iso).toLocaleDateString('es-MX', {
                year: 'numeric', month: 'long', day: 'numeric'
            });
        }

        function badgeClass(type) {
            return { VIDEO: 'bg-danger', CAROUSEL_ALBUM: 'bg-warning text-dark' }[type] || 'bg-primary';
        }

        function badgeLabel(type) {
            return { VIDEO: 'Video', CAROUSEL_ALBUM: 'Album' }[type] || 'Imagen';
        }

        function buildCard(post) {
            const div = document.createElement('div');
            div.className = 'ig-card';

            let mediaHtml = '';
            const imgSrc = (post.media_type === 'VIDEO' && post.thumbnail_url)
                ? post.thumbnail_url
                : post.media_url;

            if (imgSrc) {
                mediaHtml = `<img src="${imgSrc}" alt="Publicación de Instagram" loading="lazy">`;
            } else {
                mediaHtml = `<div class="ig-placeholder"><i class="fa-brands fa-instagram"></i></div>`;
            }

            const rawCaption = post.caption || '';
            const caption = rawCaption.length > 120
                ? rawCaption.slice(0, 120) + '...'
                : rawCaption;

            div.innerHTML = `
                ${mediaHtml}
                <div class="ig-card-body">
                    <div class="ig-card-meta">
                        <div class="ig-avatar"><i class="fa-brands fa-instagram"></i></div>
                        <div>
                            <div class="ig-author">@${post.username || 'lienzo.barberia'}</div>
                            <div class="ig-date">${formatDate(post.timestamp)}</div>
                        </div>
                        <span class="badge ${badgeClass(post.media_type)} ig-badge">${badgeLabel(post.media_type)}</span>
                    </div>
                    <p class="ig-caption">${caption || '<em style="color:#666">Sin descripcion</em>'}</p>
                    <div class="ig-actions">
                        <button class="ig-btn">
                            <i class="fa-regular fa-heart"></i>
                            ${post.like_count !== undefined ? post.like_count : '-'}
                        </button>
                        <button class="ig-btn">
                            <i class="fa-regular fa-comment"></i>
                            ${post.comments_count !== undefined ? post.comments_count : '-'}
                        </button>
                        <a href="${post.permalink || '#'}" target="_blank" rel="noopener noreferrer" class="ig-btn">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver
                        </a>
                    </div>
                </div>
            `;
            return div;
        }

        function showEmpty(msg) {
            container.innerHTML = `
                <div class="ig-empty">
                    <i class="fa-brands fa-instagram"></i>
                    <p>${msg}</p>
                </div>`;
        }

        const profileInfo = document.getElementById('ig-profile-info');

        if (!ACCESS_TOKEN) {
            if (profileInfo) profileInfo.textContent = 'Token no configurado.';
            showEmpty('Token de Instagram no configurado.');
            return;
        }

        const profileUrl = `https://graph.instagram.com/me?fields=id,username,name,biography,followers_count,media_count,profile_picture_url,website&access_token=${ACCESS_TOKEN}`;

        fetch(profileUrl)
            .then(res => res.json())
            .then(profile => {
                if (profileInfo) {
                    const username = profile.username || 'desconocido';
                    const followers = profile.followers_count !== undefined
                        ? ` - ${profile.followers_count.toLocaleString('es-MX')} seguidores`
                        : '';
                    const mediaCount = profile.media_count !== undefined
                        ? ` - ${profile.media_count} publicaciones`
                        : '';
                    profileInfo.innerHTML = `
                        <i class="fa-brands fa-instagram me-1" style="color:#d4a853"></i>
                        <strong style="color:#d4a853">@${username}</strong>${followers}${mediaCount}
                    `;
                }
            })
            .catch(() => {
                if (profileInfo) profileInfo.textContent = 'Lo mas reciente de nuestro Instagram';
            });

        const fields = 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp,username,like_count,comments_count';
        const url = `https://graph.instagram.com/me/media?fields=${fields}&limit=${LIMIT}&access_token=${ACCESS_TOKEN}`;

        fetch(url)
            .then(res => {
                if (!res.ok) return res.json().then(e => { throw e; });
                return res.json();
            })
            .then(json => {
                loader.remove();

                if (!json.data || json.data.length === 0) {
                    showEmpty('No hay publicaciones disponibles.');
                    return;
                }

                const grid = document.createElement('div');
                grid.className = 'ig-feed-grid';
                json.data.forEach(post => grid.appendChild(buildCard(post)));
                container.appendChild(grid);
            })
            .catch(err => {
                console.error('Instagram API error:', err);
                const msg = err.error ? err.error.message : JSON.stringify(err);
                showEmpty(`Error al cargar el feed: ${msg}`);
            });
    })();

    (function () {
        const player = document.getElementById('yt-inline-player');
        if (!player) return;

        const nowPlaying = document.getElementById('yt-now-playing');
        const triggers = Array.from(document.querySelectorAll('.yt-video-trigger'));

        function buildEmbedUrl(videoId) {
            return `https://www.youtube.com/embed/${encodeURIComponent(videoId)}?autoplay=1&rel=0`;
        }

        triggers.forEach((btn, index) => {
            if (index === 0) btn.classList.add('active');

            btn.addEventListener('click', () => {
                const videoId = btn.dataset.videoId;
                const title = btn.dataset.videoTitle || 'Video';

                if (!videoId) return;

                player.src = buildEmbedUrl(videoId);
                if (nowPlaying) nowPlaying.textContent = `Reproduciendo: ${title}`;

                triggers.forEach(item => item.classList.remove('active'));
                btn.classList.add('active');
            });
        });
    })();
    </script>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>





