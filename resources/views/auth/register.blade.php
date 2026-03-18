@extends('layouts.app')

@section('content')
@include('auth.partials.theme')

<div class="auth-shell auth-shell--register">
    <div class="auth-card">
        <div class="auth-visual">
            <div>
                <span class="auth-kicker">Cuenta nueva</span>
                <h1>Hola, Lienzo</h1>
                <p>Crea tu cuenta para reservar rápido y mantener tu historial de citas en un solo lugar.</p>
            </div>
            <div class="auth-meta">
                Unete y descubre beneficios exclusivos.
            </div>
        </div>

        <div class="auth-panel">
            <h2 class="auth-title">Registro</h2>
            <p class="auth-subtitle">Completa tus datos para empezar.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <label for="name">Nombre</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                    @error('name')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Correo electronico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Contrasena</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password">
                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password-confirm">Confirmar contrasena</label>
                    <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>

                <div class="auth-inline">
                    <button type="submit" class="auth-btn">Crear cuenta</button>
                </div>
            </form>

            <div class="auth-meta">
                Ya tienes cuenta?
                @if (Route::has('login'))
                    <a class="auth-link" href="{{ route('login') }}">Inicia sesión</a>
                @endif
            </div>
            <div class="auth-meta">
                <a class="auth-link" href="{{ url('/') }}">Volver al inicio</a>
            </div>
        </div>
    </div>
</div>
@endsection





