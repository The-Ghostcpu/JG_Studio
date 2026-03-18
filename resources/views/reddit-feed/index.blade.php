<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram Feed - Lienzo Barbería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f0f2f5; }

        .ig-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .ig-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }
        .ig-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }
        .ig-card .placeholder-img {
            width: 100%;
            height: 260px;
            background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }
        .author-badge {
            font-size: 0.85rem;
            color: #65676b;
        }
        .btn-interaction {
            color: #65676b;
            font-weight: 600;
        }
        .btn-interaction:hover {
            background-color: #e4e6eb;
            color: #050505;
        }
        .ig-header-icon {
            background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .badge-type {
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 20px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4">
                <i class="fa-brands fa-instagram ig-header-icon"></i>
                <span class="fw-bold">Instagram Feed</span>
                <small class="text-muted fs-6 ms-2">Lienzo Barbería</small>
            </h2>

            <div id="instagram-feed">
                <div class="text-center py-5" id="loader">
                    <div class="spinner-border text-danger" role="status"></div>
                    <p class="mt-2 text-muted">Cargando publicaciones...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const contenedor = document.querySelector('#instagram-feed');
    const loader    = document.querySelector('#loader');

    // â”€â”€â”€ Configuración â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    // Reemplaza ACCESS_TOKEN con tu token de Instagram Graph API
    // (token de larga duración generado desde Meta for Developers)
    const ACCESS_TOKEN = '{{ config("services.instagram.token", "") }}';
    const LIMIT        = 6;   // cantidad de posts a mostrar

    // â”€â”€â”€ Helpers â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    function formatDate(isoString) {
        if (!isoString) return '';
        const d = new Date(isoString);
        return d.toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' });
    }

    function mediaTypeLabel(type) {
        const map = { IMAGE: 'Imagen', VIDEO: 'Video', CAROUSEL_ALBUM: 'Álbum' };
        return map[type] || type;
    }

    function mediaTypeBadgeClass(type) {
        const map = { IMAGE: 'bg-primary', VIDEO: 'bg-danger', CAROUSEL_ALBUM: 'bg-warning text-dark' };
        return map[type] || 'bg-secondary';
    }

    function buildCard(post) {
        const div = document.createElement('div');
        div.className = 'card ig-card mb-4';

        // Imagen o placeholder
        let mediaHtml = '';
        if (post.media_type === 'VIDEO' && post.thumbnail_url) {
            mediaHtml = `<img src="${post.thumbnail_url}" alt="Miniatura del video" loading="lazy">`;
        } else if (post.media_url) {
            mediaHtml = `<img src="${post.media_url}" alt="Publicación de Instagram" loading="lazy">`;
        } else {
            mediaHtml = `
                <div class="placeholder-img">
                    <i class="fa-brands fa-instagram"></i>
                </div>`;
        }

        // Caption truncada
        const caption = post.caption
            ? (post.caption.length > 120 ? post.caption.slice(0, 120) + 'â€¦' : post.caption)
            : '<em class="text-muted">Sin descripción</em>';

        div.innerHTML = `
            ${mediaHtml}
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded-circle d-flex justify-content-center align-items-center text-white"
                         style="width:35px;height:35px;background:linear-gradient(135deg,#833ab4,#fd1d1d,#fcb045);">
                        <i class="fa-brands fa-instagram"></i>
                    </div>
                    <div class="ms-2">
                        <span class="d-block fw-bold author-badge">@${post.username ?? 'lienzo.barberia'}</span>
                        <small class="text-muted">${formatDate(post.timestamp)}</small>
                    </div>
                    <span class="badge ${mediaTypeBadgeClass(post.media_type)} badge-type ms-auto">
                        ${mediaTypeLabel(post.media_type)}
                    </span>
                </div>

                <p class="card-text">${caption}</p>

                <div class="d-flex justify-content-between border-top pt-2 mt-3">
                    <button class="btn btn-interaction flex-grow-1 border-0">
                        <i class="fa-regular fa-heart"></i>
                        ${post.like_count !== undefined ? post.like_count : 'â€”'}
                    </button>
                    <button class="btn btn-interaction flex-grow-1 border-0">
                        <i class="fa-regular fa-comment"></i>
                        ${post.comments_count !== undefined ? post.comments_count : 'â€”'}
                    </button>
                    <a href="${post.permalink}" target="_blank" rel="noopener noreferrer"
                       class="btn btn-interaction flex-grow-1 border-0">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver en Instagram
                    </a>
                </div>
            </div>
        `;
        return div;
    }

    // â”€â”€â”€ Fetch a Instagram Graph API â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    function loadFeed() {
        if (!ACCESS_TOKEN) {
            loader.innerHTML = `
                <div class="alert alert-warning text-start">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    <strong>Token no configurado.</strong><br>
                    Agrega <code>INSTAGRAM_TOKEN=tu_token</code> en el archivo <code>.env</code>
                    y configura <code>services.instagram.token</code> en <code>config/services.php</code>.
                </div>`;
            return;
        }

        const fields  = 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp,username,like_count,comments_count';
        const apiUrl  = `https://graph.instagram.com/me/media?fields=${fields}&limit=${LIMIT}&access_token=${ACCESS_TOKEN}`;

        fetch(apiUrl)
            .then(res => {
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                return res.json();
            })
            .then(json => {
                loader.style.display = 'none';

                if (!json.data || json.data.length === 0) {
                    contenedor.innerHTML = '<p class="text-muted text-center">No hay publicaciones disponibles.</p>';
                    return;
                }

                json.data.forEach(post => {
                    contenedor.appendChild(buildCard(post));
                });
            })
            .catch(err => {
                console.error('Instagram API error:', err);
                loader.innerHTML = `
                    <div class="alert alert-danger text-start">
                        <i class="fa-solid fa-circle-xmark me-2"></i>
                        <strong>Error al cargar el feed de Instagram.</strong><br>
                        <small>${err.message}</small>
                    </div>`;
            });
    }

    loadFeed();
</script>

    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>






