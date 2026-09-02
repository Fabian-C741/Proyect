@extends('layouts.app')

@section('title', 'Registrarse')

@section('content')
    <div class="auth-container">
        <div class="auth-card auth-card-lg">
            <div class="auth-heading">
                <span class="auth-icon">✨</span>
                <h1 class="auth-title">Crear cuenta</h1>
                <p class="auth-subtitle">Regístrate para comenzar a comprar</p>
            </div>

            @if($errors->any())
                <div class="form-feedback form-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Nombre completo</label>
                    <input type="text" name="name" id="name" class="form-input"
                        value="{{ old('name') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" name="email" id="email" class="form-input"
                        value="{{ old('email') }}" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" name="password" id="password" class="form-input"
                            required autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-input" required autocomplete="new-password">
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Teléfono</label>
                    <input type="text" name="phone" id="phone" class="form-input"
                        value="{{ old('phone') }}" placeholder="Opcional">
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">Dirección</label>
                    <input type="text" name="address" id="address" class="form-input"
                        value="{{ old('address') }}" placeholder="Opcional">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city" class="form-label">Ciudad</label>
                        <input type="text" name="city" id="city" class="form-input"
                            value="{{ old('city') }}" placeholder="Opcional">
                    </div>
                    <div class="form-group">
                        <label for="state" class="form-label">Provincia</label>
                        <input type="text" name="state" id="state" class="form-input"
                            value="{{ old('state') }}" placeholder="Opcional">
                    </div>
                    <div class="form-group">
                        <label for="zip" class="form-label">CP</label>
                        <input type="text" name="zip" id="zip" class="form-input"
                            value="{{ old('zip') }}" placeholder="Opcional">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">Crear cuenta</button>
            </form>

            <p class="auth-switch">
                ¿Ya tienes cuenta?
                <a href="{{ route('login') }}" class="auth-link">Ingresa</a>
            </p>
        </div>
    </div>

    <style>
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 4rem 1.5rem;
        }

        .auth-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            padding: 2.5rem;
            max-width: 600px;
            width: 100%;
        }

        .auth-heading {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-icon {
            font-size: 2.5rem;
        }

        .auth-title {
            font-size: 1.75rem;
            margin: 0.5rem 0 0.25rem;
        }

        .auth-subtitle {
            color: var(--text-muted);
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
        }

        .form-feedback {
            border-radius: var(--radius);
            padding: 0.875rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
        }

        .form-error {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .form-error ul {
            margin: 0;
            padding-left: 1.25rem;
            list-style: disc;
        }

        .auth-switch {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--text-muted);
        }

        .auth-link {
            color: var(--primary);
            font-weight: 600;
        }

        .auth-link:hover {
            text-decoration: underline;
        }
    </style>
@endsection