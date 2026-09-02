@extends('layouts.app')

@section('title', 'Ingresar')

@section('content')
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-heading">
                <span class="auth-icon">🔐</span>
                <h1 class="auth-title">Ingresar</h1>
                <p class="auth-subtitle">Accede a tu cuenta para continuar</p>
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

            <form method="POST" action="{{ route('login.submit') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" name="email" id="email" class="form-input"
                        value="{{ old('email') }}" required autofocus autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" name="password" id="password" class="form-input"
                        required autocomplete="current-password">
                </div>

                <div class="form-group form-check">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" value="1">
                        <span>Recordarme</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">Ingresar</button>
            </form>

            <p class="auth-switch">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}" class="auth-link">Regístrate</a>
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
            max-width: 440px;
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

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
        }

        .form-check {
            flex-direction: row;
            align-items: center;
        }

        .checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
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