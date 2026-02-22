@extends('layouts.app')

@section('content')
<style>
    :root {
        --ink: #1e1d1b;
        --muted: #5f5b56;
        --accent: #4b2bd9;
        --accent-soft: #6b4cff;
        --panel: #ffffff;
        --border: #e5e0d8;
    }

    body {
        background: radial-gradient(circle at top left, #5d2bff 0%, #3e1c8c 30%, #1a0c3d 65%, #0b0a12 100%);
        font-family: "Manrope", "Segoe UI", sans-serif;
    }

    .auth-wrap {
        min-height: 100vh;
        display: grid;
        place-items: center;
        padding: 32px 16px;
    }

    .auth-card {
        width: min(960px, 95vw);
        display: grid;
        grid-template-columns: 1fr 1fr;
        background: var(--panel);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(7, 5, 20, 0.45);
    }

    .auth-visual {
        position: relative;
        padding: 48px 40px;
        color: #f5f2ff;
        background: linear-gradient(140deg, rgba(255, 81, 132, 0.95), rgba(88, 44, 176, 0.95)),
            radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.15), transparent 55%);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 24px;
    }

    .auth-visual h1 {
        margin: 0;
        font-size: clamp(2.5rem, 4vw, 3.4rem);
        line-height: 1.05;
        letter-spacing: 0.01em;
    }

    .auth-visual p {
        margin: 0;
        color: rgba(255, 255, 255, 0.8);
        max-width: 280px;
        font-size: 0.95rem;
    }

    .auth-form {
        padding: 52px 48px;
        display: flex;
        flex-direction: column;
        gap: 24px;
        color: var(--ink);
    }

    .auth-form h2 {
        margin: 0;
        font-size: 1.8rem;
    }

    .field {
        display: grid;
        gap: 8px;
    }

    .field label {
        font-size: 0.9rem;
        color: var(--muted);
    }

    .field input {
        border: none;
        border-bottom: 2px solid #d2c8bf;
        padding: 10px 6px;
        font-size: 1rem;
        outline: none;
    }

    .field input:focus {
        border-bottom-color: var(--accent);
    }

    .error-text {
        color: #b3261e;
        font-size: 0.85rem;
    }

    .auth-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .auth-submit {
        border: none;
        border-radius: 999px;
        padding: 12px 28px;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(120deg, var(--accent), var(--accent-soft));
        cursor: pointer;
        box-shadow: 0 12px 24px rgba(75, 43, 217, 0.35);
        margin-top: 10px;
    }

    .auth-link {
        color: var(--accent);
        text-decoration: none;
        font-weight: 600;
    }

    .auth-footer {
        font-size: 0.95rem;
        color: var(--muted);
    }

    @media (max-width: 900px) {
        .auth-card {
            grid-template-columns: 1fr;
        }

        .auth-visual {
            min-height: 240px;
        }
    }
</style>

<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-visual">
            <div>
                <h1>Hola<br>Lienzo.</h1>
                <p>Crea tu cuenta y empieza a reservar con una experiencia clara y elegante.</p>
            </div>
            <div>
                <p>Únete y descubre beneficios exclusivos.</p>
            </div>
        </div>

        <div class="auth-form">
            <h2>Registro</h2>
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
                    <label for="email">Correo</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password">
                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password-confirm">Confirmar Password</label>
                    <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>

                <div class="auth-actions">
                    <button type="submit" class="auth-submit">Crear cuenta</button>
                </div>
            </form>

            <div class="auth-footer">
                ¿Ya tienes cuenta?
                @if (Route::has('login'))
                    <a class="auth-link" href="{{ route('login') }}">Inicia sesión</a>
                @endif
            </div>
            <div class="auth-footer">
                <a class="auth-link" href="{{ url('/') }}">Volver al inicio</a>
            </div>
        </div>
    </div>
</div>
@endsection
