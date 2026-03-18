<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Productos</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|poppins:300,400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
</head>
<body>
    <section class="section section--light" style="min-height: 100vh; padding-top: 48px;">
        <div class="section__heading">
            <h2>Productos</h2>
            <span class="section__line"></span>
        </div>

        <div style="max-width: 820px; margin: 0 auto;">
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

            <form method="POST" action="{{ route('admin.products.store') }}" style="margin-top: 16px;">
                @csrf
                <label style="display:block; margin-top: 12px;">Nombre</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 10px;">

                <label style="display:block; margin-top: 12px;">Descripción</label>
                <textarea name="description" rows="3" style="width: 100%; padding: 10px;">{{ old('description') }}</textarea>

                <label style="display:block; margin-top: 12px;">Precio</label>
                <input type="number" name="price" step="0.01" value="{{ old('price', 0) }}" required style="width: 100%; padding: 10px;">

                <label style="display:block; margin-top: 12px;">URL de imagen</label>
                <input type="text" name="image_url" value="{{ old('image_url') }}" style="width: 100%; padding: 10px;">

                <label style="display:block; margin-top: 12px;">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', true))>
                    Destacado
                </label>

                <label style="display:block; margin-top: 12px;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                    Activo
                </label>

                <button type="submit" class="btn-primary" style="margin-top: 16px;">Crear producto</button>
            </form>

            <h3 style="margin-top: 36px;">Listado</h3>
            <div style="margin-top: 12px;">
                @forelse ($products as $product)
                    <div style="display:flex; justify-content: space-between; align-items:center; padding: 10px 0; border-bottom: 1px solid #eee;">
                        <div>
                            <strong>{{ $product->name }}</strong>
                            <div style="font-size: 14px; color: #555;">${{ number_format($product->price, 2) }}</div>
                        </div>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-primary" style="padding: 6px 12px; font-size: 0.7rem;">Eliminar</button>
                        </form>
                    </div>
                @empty
                    <p>No hay productos aún.</p>
                @endforelse
            </div>
        </div>
    </section>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>






