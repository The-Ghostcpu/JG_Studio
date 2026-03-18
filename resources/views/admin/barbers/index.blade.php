<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Barberos</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|poppins:300,400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
</head>
<body>
    <section class="section" style="min-height: 100vh; padding-top: 48px;">
        <div class="section__grid" style="grid-template-columns: 1fr; max-width: 860px; margin: 0 auto;">
            <div>
                <h1>Barberos</h1>
                <p>Gestiona los barberos activos.</p>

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

                <form method="POST" action="{{ route('admin.barbers.store') }}" style="margin-top: 16px;">
                    @csrf
                    <label style="display:block; margin-top: 12px;">Nombre</label>
                    <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 10px;">

                    <label style="display:block; margin-top: 12px;">Bio</label>
                    <textarea name="bio" rows="3" style="width: 100%; padding: 10px;">{{ old('bio') }}</textarea>

                    <label style="display:block; margin-top: 12px;">Teléfono</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" style="width: 100%; padding: 10px;">

                    <label style="display:block; margin-top: 12px;">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 10px;">

                    <label style="display:block; margin-top: 12px;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active'))>
                        Activo
                    </label>

                    <button type="submit" class="btn-primary" style="margin-top: 16px;">Crear barbero</button>
                </form>

                <h2 style="margin-top: 32px;">Listado</h2>
                <div style="margin-top: 12px;">
                    @forelse ($barbers as $barber)
                        <div style="display:flex; justify-content: space-between; align-items:center; padding: 10px 0; border-bottom: 1px solid #eee;">
                            <div>
                                <strong>{{ $barber->name }}</strong>
                                <div style="font-size: 14px; color: #555;">{{ $barber->email ?? 'Sin email' }} · {{ $barber->phone ?? 'Sin teléfono' }}</div>
                            </div>
                            <form method="POST" action="{{ route('admin.barbers.destroy', $barber) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-ghost">Eliminar</button>
                            </form>
                        </div>
                    @empty
                        <p>No hay barberos aún.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>






