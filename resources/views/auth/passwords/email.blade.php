@extends('layouts.app')

@section('content')
@include('auth.partials.theme')

<div class="auth-shell auth-shell--recover">
    <div class="auth-card">
        <div class="auth-visual">
            <div>
                <span class="auth-kicker">Recuperacion</span>
                <h1>Recupera tu acceso</h1>
                <p>Te enviaremos un enlace para restablecer tu contrasena y volver a entrar a tu cuenta.</p>
            </div>
            <div class="auth-meta">
                Revisa tambien spam o promociones.
            </div>
        </div>

        <div class="auth-panel">
            <h2 class="auth-title">Restablecer contrasena</h2>
            <p class="auth-subtitle">Ingresa el correo asociado a tu cuenta.</p>

            @if (session('status'))
                <div class="alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="field">
                    <label for="email">Correo electronico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-inline">
                    <button type="submit" class="auth-btn">Enviar enlace de recuperacion</button>
                </div>
            </form>

            <div class="auth-meta">
                <a class="auth-link" href="{{ route('login') }}">Volver a iniciar sesión</a>
            </div>
        </div>
    </div>
</div>
@endsection





