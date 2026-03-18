@extends('layouts.app')

@section('content')
@include('auth.partials.theme')

<div class="auth-shell auth-shell--login">
    <div class="auth-card">
        <div class="auth-visual">
            <div>
                <span class="auth-kicker">JGSTUDIO</span>
                <h1>Bienvenido de vuelta</h1>
                <p>Inicia sesión para gestionar tus citas, revisar horarios y mantener tu perfil al día.</p>
            </div>
            <div class="auth-meta">
                Estilo clasico, precision moderna.
            </div>
        </div>

        <div class="auth-panel">
            <h2 class="auth-title">Iniciar sesión</h2>
            <p class="auth-subtitle">Accede con tu correo y contrasena.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Correo electronico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Contrasena</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-inline">
                    <label class="auth-check">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        Recordarme
                    </label>

                    @if (Route::has('password.request'))
                        <a class="auth-link" href="{{ route('password.request') }}">Olvide mi contrasena</a>
                    @endif
                </div>

                <div class="auth-inline">
                    <button type="submit" class="auth-btn">Entrar</button>
                </div>
            </form>

            <div class="auth-meta">
                No tienes cuenta?
                @if (Route::has('register'))
                    <a class="auth-link" href="{{ route('register') }}">Registrate</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection





