<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Servicios</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|poppins:300,400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
    <style>
        .btn-delete {
            border: 0;
            border-radius: 14px;
            background: linear-gradient(180deg, #c74842 0%, #b73b36 100%);
            color: #ffe6cc;
            font-weight: 700;
            font-size: 1.8rem;
            line-height: 1;
            padding: 12px 16px;
            cursor: pointer;
            min-width: 98px;
            transition: transform 0.16s ease, filter 0.16s ease, box-shadow 0.16s ease;
            box-shadow: 0 8px 18px rgba(183, 59, 54, 0.35);
        }

        .btn-delete:hover {
            transform: translateY(-1px);
            filter: brightness(1.05);
        }

        .btn-delete:active {
            transform: translateY(0);
            filter: brightness(0.96);
        }
    </style>
</head>
<body>
    <section class="section" style="min-height: 100vh; padding-top: 48px;">
        <div class="section__grid" style="grid-template-columns: 1fr; max-width: 860px; margin: 0 auto;">
            <div>
                <h1>Servicios</h1>
                <p>Gestiona los servicios activos.</p>

                @if (session('status'))
                    <div style="margin: 16px 0; padding: 12px 16px; background: #f2f2f2; border-radius: 8px;">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div style="margin: 16px 0; padding: 12px 16px; background: #ffe9e9; border-radius: 8px;">
                        <ul style="margin: 0; padding-left: 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.services.store') }}" style="margin-top: 16px;">
                    @csrf
                    <label style="display:block; margin-top: 12px;">Nombre</label>
                    <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 10px;">

                    <label style="display:block; margin-top: 12px;">Descripción</label>
                    <textarea name="description" rows="3" style="width: 100%; padding: 10px;">{{ old('description') }}</textarea>

                    <label style="display:block; margin-top: 12px;">Duración (minutos)</label>
                    <input type="number" name="duration_minutes" value="{{ old('duration_minutes', 30) }}" min="5" max="480" required style="width: 100%; padding: 10px;">

                    <label style="display:block; margin-top: 12px;">Precio</label>
                    <input type="number" name="price" step="0.01" value="{{ old('price', 0) }}" required style="width: 100%; padding: 10px;">

                    <label style="display:block; margin-top: 12px;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                        Activo
                    </label>

                    <button type="submit" class="btn-primary" style="margin-top: 16px;">Crear servicio</button>
                </form>

                <h2 style="margin-top: 32px;">Listado</h2>
                <div style="margin-top: 12px;">
                    @forelse ($services as $service)
                        <div style="display:flex; justify-content: space-between; align-items:center; padding: 10px 0; border-bottom: 1px solid #eee;">
                            <div>
                                <strong>{{ $service->name }}</strong>
                                <div style="font-size: 14px; color: #555;">{{ $service->duration_minutes }} min · ${{ number_format($service->price, 2) }}</div>
                            </div>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Eliminar</button>
                            </form>
                        </div>
                    @empty
                        <p>No hay servicios aún.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>






