@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('adminlte_css_pre')
    <link rel="stylesheet" href="{{ asset('vendor/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <style>
        /* Cambiar color del título TransCopacabana a negro */
        .auth-page .login-box .card-header,
        .auth-page .login-box .card-title,
        .auth-page .brand-link,
        .login-logo a {
            color: #000 !important;
        }

        .login-logo {
            margin-bottom: 20px;
        }

        .login-logo a {
            font-weight: bold;
            font-size: 2.2rem;
        }
    </style>
@stop

@php( $login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login') )
@php( $register_url = View::getSection('register_url') ?? config('adminlte.register_url', 'register') )
@php( $password_reset_url = View::getSection('password_reset_url') ?? config('adminlte.password_reset_url', 'password/reset') )

@if (config('adminlte.use_route_url', false))
    @php( $login_url = $login_url ? route($login_url) : '' )
    @php( $register_url = $register_url ? route($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? route($password_reset_url) : '' )
@else
    @php( $login_url = $login_url ? url($login_url) : '' )
    @php( $register_url = $register_url ? url($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? url($password_reset_url) : '' )
@endif

@section('auth_header', 'Iniciar Sesión')

@section('auth_body')

<style>
.login-box {
    width: 400px;
    margin: 5% auto;
}

.login-card-body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.login-logo a {
    color: #fff;
    font-size: 2rem;
    font-weight: 300;
    text-decoration: none;
    margin-bottom: 2rem;
    display: block;
    text-align: center;
}

.input-group {
    margin-bottom: 1.5rem;
    position: relative;
}

.form-control {
    background: rgba(255,255,255,0.9);
    border: 2px solid transparent;
    border-radius: 10px;
    padding: 12px 15px;
    font-size: 16px;
    transition: all 0.3s ease;
    box-shadow: none;
}

.form-control:focus {
    background: #fff;
    border-color: #ffd700;
    box-shadow: 0 0 10px rgba(255,215,0,0.3);
}

.form-control::placeholder {
    color: #999;
    font-style: italic;
}

.input-group-text {
    background: rgba(255,255,255,0.9);
    border: 2px solid transparent;
    border-radius: 10px 0 0 10px;
    border-right: none;
}

.form-control.has-icon {
    border-radius: 0 10px 10px 0;
    border-left: none;
}

.password-toggle {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #666;
    z-index: 10;
    background: none;
    border: none;
    font-size: 18px;
}

.password-toggle:hover {
    color: #333;
}

.btn-primary {
    background: linear-gradient(135deg, #ffd700 0%, #ffb347 100%);
    border: none;
    border-radius: 25px;
    padding: 14px 25px;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(255,215,0,0.3);
    color: #333;
    width: 100%;
    white-space: nowrap;
    min-height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-container {
    width: 100%;
    padding-left: 10px;
}

@media (max-width: 576px) {
    .btn-container {
        padding-left: 0;
    }

    .btn-primary {
        font-size: 12px;
        padding: 12px 20px;
    }
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255,215,0,0.4);
    background: linear-gradient(135deg, #ffb347 0%, #ffd700 100%);
}

.icheck-primary {
    margin-top: 1rem;
}

.forgot-password {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s ease;
}

.forgot-password:hover {
    color: #ffd700;
    text-decoration: none;
}

.register-link {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: color 0.3s ease;
}

.register-link:hover {
    color: #ffd700;
    text-decoration: none;
}

.login-title {
    color: #fff;
    text-align: center;
    margin-bottom: 2rem;
    font-weight: 300;
    font-size: 1.8rem;
}

.alert {
    border-radius: 10px;
    margin-bottom: 1rem;
}
</style>

<div class="login-card-body">
    <p class="login-title">Bienvenido a TransCopacabana</p>

    <form action="{{ $login_url }}" method="post">
        @csrf

        {{-- Email field --}}
        <div class="input-group">
            <div class="input-group-prepend">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>
            <input type="email" name="email" class="form-control has-icon @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="Ejemplo: usuario@transcopa.com" required autofocus>

            @error('email')
                <div class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>

        {{-- Password field --}}
        <div class="input-group" style="position: relative;">
            <div class="input-group-prepend">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
            <input type="password" id="password" name="password" class="form-control has-icon @error('password') is-invalid @enderror"
                   placeholder="Ejemplo: MiContraseña123" required>
            <button type="button" class="password-toggle" onclick="togglePassword()">
                <i class="fas fa-eye" id="toggleIcon"></i>
            </button>

            @error('password')
                <div class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>

        {{-- Remember me checkbox --}}
        <div class="row">
            <div class="col-7">
                <div class="icheck-primary">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" style="color: rgba(255,255,255,0.8);">
                        Recordarme
                    </label>
                </div>
            </div>

            {{-- Login button --}}
            <div class="col-5 btn-container">
                <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
            </div>
        </div>
    </form>

    {{-- Password reset link --}}
    @if($password_reset_url)
        <p class="mt-3 mb-1">
            <a href="{{ $password_reset_url }}" class="forgot-password">
                ¿Olvidaste tu contraseña?
            </a>
        </p>
    @endif

    {{-- Register link --}}
    @if($register_url)
        <p class="mb-0">
            <a href="{{ $register_url }}" class="register-link">
                Registrar nueva cuenta
            </a>
        </p>
    @endif

</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

// Agregar animaciones suaves
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.form-control');

    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentNode.style.transform = 'scale(1.02)';
        });

        input.addEventListener('blur', function() {
            this.parentNode.style.transform = 'scale(1)';
        });
    });
});
</script>

@stop
