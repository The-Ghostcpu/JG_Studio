@extends('layouts.app')

@section('content')
@include('auth.partials.theme')

<div class="auth-shell auth-shell--recover">
    <div class="auth-card">
        <div class="auth-visual">
            <div>
                <span class="auth-kicker">Nueva contrasena</span>
                <h1>Configura tu clave</h1>
                <p>Define una contrasena segura para volver a entrar y proteger tu cuenta.</p>
            </div>
            <div class="auth-meta">
                Usa una combinacion unica y facil de recordar.
            </div>
        </div>

        <div class="auth-panel">
            <h2 class="auth-title">Actualizar contrasena</h2>
            <p class="auth-subtitle">Completa los campos para finalizar el cambio.</p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="field">
                    <label for="email">Correo electronico</label>
                    <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Contrasena nueva</label>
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
                    <button type="submit" class="auth-btn">Guardar contrasena</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection





