<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>TransCopacabana - Tu Seguridad es Nuestra Prioridad</title>

        <!-- Bootstrap -->
        <link href="inicio/plugins/bootstrap/bootstrap.min.css" rel="stylesheet">
        <!-- themify icon -->
        <link rel="stylesheet" href="inicio/plugins/themify-icons/themify-icons.css">
        <!-- Slick Carousel -->
        <link href="inicio/plugins/slick/slick.css" rel="stylesheet">
        <!-- Slick Carousel Theme -->
        <link href="inicio/plugins/slick/slick-theme.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- CUSTOM CSS -->
        <link href="inicio/css/style.css" rel="stylesheet">
        <link href="inicio/css/custom-improvements.css" rel="stylesheet">

        <!-- FAVICON -->
        <link href="inicio/images/favicon.png" rel="shortcut icon">

        <!-- Estilos personalizados mejorados -->
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Poppins', sans-serif;
                line-height: 1.6;
                overflow-x: hidden;
            }

            /* Navbar mejorado */
            .main-nav {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                box-shadow: 0 2px 20px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
                padding: 0.5rem 0;
            }

            .main-nav.scrolled {
                background: rgba(255, 255, 255, 0.98);
                box-shadow: 0 5px 30px rgba(0,0,0,0.15);
            }

            .navbar-brand img {
                transition: transform 0.3s ease;
            }

            .navbar-brand:hover img {
                transform: scale(1.05);
            }

            .nav-link {
                font-weight: 500;
                color: #333 !important;
                transition: all 0.3s ease;
                position: relative;
                margin: 0 10px;
                padding: 10px 0 !important;
            }

            .nav-link:hover {
                color: #007bff !important;
                transform: translateY(-2px);
            }

            .nav-link::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 50%;
                width: 0;
                height: 2px;
                background: linear-gradient(45deg, #007bff, #0056b3);
                transition: all 0.3s ease;
                transform: translateX(-50%);
            }

            .nav-link:hover::after {
                width: 100%;
            }

            /* Banner principal mejorado */
            .hero-section {
                background: linear-gradient(135deg,
                    rgba(0, 123, 255, 0.9) 0%,
                    rgba(0, 86, 179, 0.9) 50%,
                    rgba(25, 25, 112, 0.9) 100%),
                    url('inicio/images/backgrounds/trans-copacabana-1.jpg');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                min-height: 100vh;
                display: flex;
                align-items: center;
                position: relative;
                overflow: hidden;
            }

            .hero-section::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,1000 1000,0 1000,1000"/></svg>');
                animation: float 6s ease-in-out infinite;
            }

            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }

            .hero-content {
                position: relative;
                z-index: 2;
            }

            .hero-title {
                font-size: 3.5rem;
                font-weight: 800;
                color: #fff;
                margin-bottom: 1.5rem;
                text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
                line-height: 1.2;
                animation: slideInLeft 1s ease-out;
            }

            .hero-subtitle {
                font-size: 1.4rem;
                color: rgba(255,255,255,0.9);
                margin-bottom: 2rem;
                font-weight: 400;
                animation: slideInLeft 1s ease-out 0.2s both;
            }

            .hero-description {
                font-size: 1.1rem;
                color: rgba(255,255,255,0.8);
                margin-bottom: 3rem;
                line-height: 1.6;
                animation: slideInLeft 1s ease-out 0.4s both;
            }

            @keyframes slideInLeft {
                from {
                    opacity: 0;
                    transform: translateX(-50px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            /* Botones mejorados */
            .btn-hero {
                background: linear-gradient(45deg, #ffd700, #ffb347);
                border: none;
                padding: 15px 40px;
                font-size: 1.1rem;
                font-weight: 600;
                border-radius: 50px;
                color: #333;
                text-transform: uppercase;
                letter-spacing: 1px;
                transition: all 0.3s ease;
                box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
                margin-right: 20px;
                margin-bottom: 20px;
                text-decoration: none;
                display: inline-block;
                animation: slideInUp 1s ease-out 0.6s both;
            }

            .btn-hero:hover {
                transform: translateY(-3px);
                box-shadow: 0 12px 35px rgba(255, 215, 0, 0.4);
                color: #333;
                text-decoration: none;
            }

            .btn-secondary {
                background: transparent;
                border: 2px solid #fff;
                padding: 15px 40px;
                font-size: 1.1rem;
                font-weight: 600;
                border-radius: 50px;
                color: #fff;
                text-transform: uppercase;
                letter-spacing: 1px;
                transition: all 0.3s ease;
                text-decoration: none;
                display: inline-block;
                animation: slideInUp 1s ease-out 0.8s both;
            }

            .btn-secondary:hover {
                background: #fff;
                color: #007bff;
                transform: translateY(-3px);
                text-decoration: none;
            }

            @keyframes slideInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Sección de características */
            .features-section {
                padding: 100px 0;
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            }

            .feature-card {
                background: #fff;
                border-radius: 20px;
                padding: 3rem 2rem;
                text-align: center;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
                margin-bottom: 30px;
                border: 1px solid rgba(0,123,255,0.1);
            }

            .feature-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 20px 40px rgba(0,0,0,0.15);
                border-color: #007bff;
            }

            .feature-icon {
                width: 80px;
                height: 80px;
                background: linear-gradient(45deg, #007bff, #0056b3);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 2rem;
                font-size: 2rem;
                color: #fff;
                transition: all 0.3s ease;
            }

            .feature-card:hover .feature-icon {
                transform: scale(1.1) rotate(5deg);
            }

            .feature-title {
                font-size: 1.5rem;
                font-weight: 600;
                color: #333;
                margin-bottom: 1rem;
            }

            .feature-description {
                color: #666;
                line-height: 1.6;
            }

            /* Estadísticas */
            .stats-section {
                background: linear-gradient(45deg, #007bff, #0056b3);
                padding: 80px 0;
                color: #fff;
            }

            .stat-item {
                text-align: center;
                margin-bottom: 30px;
            }

            .stat-number {
                font-size: 3rem;
                font-weight: 800;
                display: block;
                margin-bottom: 0.5rem;
                color: #ffd700;
            }

            .stat-label {
                font-size: 1.1rem;
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .hero-title {
                    font-size: 2.5rem;
                }

                .hero-subtitle {
                    font-size: 1.2rem;
                }

                .btn-hero, .btn-secondary {
                    padding: 12px 25px;
                    font-size: 1rem;
                    margin-right: 10px;
                }

                .feature-card {
                    padding: 2rem 1.5rem;
                }
            }

            /* Animaciones de scroll */
            .animate-on-scroll {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.6s ease;
            }

            .animate-on-scroll.animated {
                opacity: 1;
                transform: translateY(0);
            }
        </style>
    </head>
    <body class="body-wrapper">

        <!-- Preloader -->
        <div class="preloader">
            <div class="preloader-content">
                <div class="preloader-logo"></div>
                <h3 style="color: #ffd700; font-weight: 600;">TransCopacabana</h3>
                <p style="color: rgba(255,255,255,0.8);">Cargando experiencia mejorada...</p>
            </div>
        </div>

        <nav class="navbar main-nav fixed-top navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="#home">
                    <img src="inicio/images/logo.png" alt="TransCopacabana Logo" width="220" height="100">
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="ti-menu text-dark"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto">
                        @if (Route::has('login'))
                            @auth
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ url('/admin') }}">
                                        <i class="fas fa-tachometer-alt"></i> Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#" onclick="logoutUser()">
                                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                    </a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link" href="#" onclick="openLoginModal()">
                                        <i class="fas fa-sign-in-alt"></i> Inicio de Sesión
                                    </a>
                                </li>
                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('register') }}">
                                            <i class="fas fa-user-plus"></i> Registro
                                        </a>
                                    </li>
                                @endif
                            @endauth
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" href="#features">
                                <i class="fas fa-shield-alt"></i> Servicios
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#stats">
                                <i class="fas fa-chart-line"></i> Estadísticas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">
                                <i class="fas fa-envelope"></i> Contacto
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!--=====================================
    =            Homepage Banner            =
    ======================================-->

        <!-- Banner Principal Mejorado -->
        <section class="hero-section" id="home">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 hero-content">
                        <h1 class="hero-title">
                            <span class="text-white">Trans</span>
                            <span class="text-warning">Copacabana</span>
                        </h1>
                        <p class="hero-subtitle">
                            Tu Seguridad es Nuestra Prioridad
                        </p>
                        <p class="hero-description">
                            Sistema avanzado de monitoreo y gestión de transporte público.
                            Tecnología de punta para garantizar viajes seguros y eficientes
                            en toda la región de Copacabana.
                        </p>
                        <div class="hero-actions">
                            @guest
                                <a href="#" onclick="openLoginModal()" class="btn-hero">
                                    <i class="fas fa-sign-in-alt"></i> Acceder al Sistema
                                </a>
                            @else
                                <a href="{{ url('/admin') }}" class="btn-hero">
                                    <i class="fas fa-tachometer-alt"></i> Ir al Dashboard
                                </a>
                            @endguest
                            <a href="#features" class="btn-secondary">
                                <i class="fas fa-info-circle"></i> Conocer Más
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="hero-image animate-on-scroll">
                            <img data-src="inicio/images/phones/phone-2.png" alt="App TransCopacabana"
                                 class="img-fluid lazy" style="filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));"
                                 src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='600'%3E%3Crect width='100%25' height='100%25' fill='%23f0f0f0'/%3E%3C/svg%3E">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de Características -->
        <section class="features-section" id="features">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title animate-on-scroll" style="font-size: 3rem; font-weight: 700; color: #333; margin-bottom: 1rem;">
                            Nuestros Servicios
                        </h2>
                        <p class="section-subtitle animate-on-scroll" style="font-size: 1.2rem; color: #666; max-width: 600px; margin: 0 auto;">
                            Tecnología avanzada para un transporte más seguro y eficiente
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate-on-scroll">
                            <div class="feature-icon">
                                <i class="fas fa-video"></i>
                            </div>
                            <h3 class="feature-title">Monitoreo en Tiempo Real</h3>
                            <p class="feature-description">
                                Sistema de videovigilancia 24/7 con cámaras de alta definición
                                para garantizar la seguridad de todos los pasajeros.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate-on-scroll">
                            <div class="feature-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h3 class="feature-title">Rastreo GPS</h3>
                            <p class="feature-description">
                                Localización precisa de todas las unidades de transporte
                                para optimizar rutas y tiempos de viaje.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate-on-scroll">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3 class="feature-title">Protección Avanzada</h3>
                            <p class="feature-description">
                                Sistemas de seguridad integrados con alertas automáticas
                                y respuesta inmediata ante cualquier eventualidad.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate-on-scroll">
                            <div class="feature-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h3 class="feature-title">App Móvil</h3>
                            <p class="feature-description">
                                Aplicación intuitiva para usuarios y conductores con
                                información en tiempo real y funciones de emergencia.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate-on-scroll">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3 class="feature-title">Análisis de Datos</h3>
                            <p class="feature-description">
                                Reportes detallados y estadísticas para mejorar
                                continuamente la calidad del servicio de transporte.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate-on-scroll">
                            <div class="feature-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h3 class="feature-title">Soporte 24/7</h3>
                            <p class="feature-description">
                                Atención al cliente las 24 horas del día para resolver
                                cualquier consulta o emergencia de manera inmediata.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de Estadísticas -->
        <section class="stats-section" id="stats">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 style="font-size: 3rem; font-weight: 700; margin-bottom: 1rem;">
                            Nuestros Números
                        </h2>
                        <p style="font-size: 1.2rem; opacity: 0.9;">
                            Resultados que demuestran nuestro compromiso con la excelencia
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-item animate-on-scroll">
                            <span class="stat-number" data-count="150">0</span>
                            <span class="stat-label">Vehículos Monitoreados</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-item animate-on-scroll">
                            <span class="stat-number" data-count="50000">0</span>
                            <span class="stat-label">Pasajeros Diarios</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-item animate-on-scroll">
                            <span class="stat-number" data-count="25">0</span>
                            <span class="stat-label">Rutas Cubiertas</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-item animate-on-scroll">
                            <span class="stat-number" data-count="99">0</span>
                            <span class="stat-label">% Satisfacción</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--====  End of Homepage Banner  ====-->

        <!--===========================
    =            About            =
    ============================-->

        <!-- Modal de Login -->
        <div id="loginModal" class="login-modal">
            <div class="modal-content">
                <span class="close-modal" onclick="closeLoginModal()">&times;</span>

                <div class="login-container">
                    <div class="login-header">
                        <h2>TransCopacabana</h2>
                        <p>Bienvenido a TransCopacabana</p>
                    </div>

                    <form action="{{ route('login') }}" method="post" class="login-form">
                        @csrf

                        {{-- Email field --}}
                        <div class="input-group-modal">
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <input type="email" name="email" class="form-input @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="Ejemplo: usuario@transcopa.com" required autofocus>

                            @error('email')
                                <div class="error-message">
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
                        </div>

                        {{-- Password field --}}
                        <div class="input-group-modal">
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <input type="password" id="modalPassword" name="password" class="form-input @error('password') is-invalid @enderror"
                                   placeholder="Ejemplo: MiContraseña123" required>
                            <button type="button" class="password-toggle-modal" onclick="toggleModalPassword()">
                                <i class="fas fa-eye" id="modalToggleIcon"></i>
                            </button>

                            @error('password')
                                <div class="error-message">
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
                        </div>

                        {{-- Remember me checkbox --}}
                        <div class="checkbox-container">
                            <input type="checkbox" id="modalRemember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label for="modalRemember">Recordarme</label>
                        </div>

                        {{-- Login button --}}
                        <button type="submit" class="login-btn">Iniciar Sesión</button>

                        {{-- Links --}}
                        <div class="login-links">
                            @if(Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="forgot-link">
                                    ¿Olvidaste tu contraseña?
                                </a>
                            @endif

                            @if(Route::has('register'))
                                <a href="{{ route('register') }}" class="register-link">
                                    Registrar nueva cuenta
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- CSS para el Modal -->
        <style>
        .login-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            position: relative;
            margin: 3% auto;
            width: 90%;
            max-width: 450px;
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .close-modal {
            position: absolute;
            right: 20px;
            top: 15px;
            color: #fff;
            font-size: 30px;
            font-weight: bold;
            cursor: pointer;
            z-index: 1000;
            transition: color 0.3s ease;
        }

        .close-modal:hover {
            color: #ffd700;
        }

        .login-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            position: relative;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header h2 {
            color: #000;
            font-size: 2.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: #fff;
            font-size: 1.1rem;
            margin: 0;
        }

        .input-group-modal {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            z-index: 2;
        }

        .form-input {
            width: 100%;
            background: rgba(255,255,255,0.9);
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 15px 15px 15px 45px;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: none;
            outline: none;
        }

        .form-input:focus {
            background: #fff;
            border-color: #ffd700;
            box-shadow: 0 0 15px rgba(255,215,0,0.3);
        }

        .form-input::placeholder {
            color: #999;
            font-style: italic;
        }

        .password-toggle-modal {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            font-size: 18px;
            z-index: 2;
        }

        .password-toggle-modal:hover {
            color: #333;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .checkbox-container input[type="checkbox"] {
            margin-right: 10px;
            transform: scale(1.2);
        }

        .checkbox-container label {
            color: rgba(255,255,255,0.9);
            font-size: 14px;
            cursor: pointer;
        }

        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, #ffd700 0%, #ffb347 100%);
            border: none;
            border-radius: 25px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #333;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(255,215,0,0.3);
            margin-bottom: 1.5rem;
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(255,215,0,0.4);
            background: linear-gradient(135deg, #ffb347 0%, #ffd700 100%);
        }

        .login-links {
            text-align: center;
        }

        .login-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 14px;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .login-links a:hover {
            color: #ffd700;
            text-decoration: none;
        }

        .error-message {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 5px;
            background: rgba(255,255,255,0.9);
            padding: 5px 10px;
            border-radius: 5px;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .modal-content {
                width: 95%;
                margin: 10% auto;
            }

            .login-container {
                padding: 2rem;
            }

            .login-header h2 {
                font-size: 1.8rem;
            }

            .form-input {
                padding: 12px 12px 12px 40px;
                font-size: 14px;
            }
        }
        </style>

        <!-- JavaScript para el Modal -->
        <script>
        function openLoginModal() {
            document.getElementById('loginModal').style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevenir scroll del fondo
        }

        function closeLoginModal() {
            document.getElementById('loginModal').style.display = 'none';
            document.body.style.overflow = 'auto'; // Restaurar scroll
        }

        function toggleModalPassword() {
            const passwordField = document.getElementById('modalPassword');
            const toggleIcon = document.getElementById('modalToggleIcon');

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

        // Cerrar modal al hacer clic fuera del contenido
        window.onclick = function(event) {
            const modal = document.getElementById('loginModal');
            if (event.target == modal) {
                closeLoginModal();
            }
        }

        // Cerrar modal con la tecla Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLoginModal();
            }
        });

        // Función para logout
        function logoutUser() {
            if (confirm('¿Estás seguro de que deseas cerrar sesión?')) {
                // Crear un formulario temporal para el logout
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("logout") }}';

                const token = document.createElement('input');
                token.type = 'hidden';
                token.name = '_token';
                token.value = '{{ csrf_token() }}';

                form.appendChild(token);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Animaciones de scroll
        document.addEventListener('DOMContentLoaded', function() {
            // Navbar scroll effect
            const navbar = document.querySelector('.main-nav');

            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            // Scroll animations
            const animateElements = document.querySelectorAll('.animate-on-scroll');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            animateElements.forEach((el) => {
                observer.observe(el);
            });

            // Counter animation
            const counters = document.querySelectorAll('.stat-number');

            const countUp = (element) => {
                const target = parseInt(element.getAttribute('data-count'));
                const increment = target / 200;
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        element.textContent = target.toLocaleString();
                        clearInterval(timer);
                    } else {
                        element.textContent = Math.floor(current).toLocaleString();
                    }
                }, 10);
            };

            const counterObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        countUp(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            });

            counters.forEach((counter) => {
                counterObserver.observe(counter);
            });

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
        </script>

        <!-- jQuery y Bootstrap JS (si es necesario) -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="inicio/plugins/bootstrap/bootstrap.min.js"></script>

        <!-- TransCopacabana Enhanced JS -->
        <script>
            // Variables globales para el script
            window.logoutRoute = '{{ route("logout") }}';
            window.csrfToken = '{{ csrf_token() }}';
        </script>
        <script src="inicio/js/transcopa-enhanced.js"></script>

        <!-- Mostrar modal si hay errores de login -->
        @if($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    openLoginModal();
                });
            </script>
        @endif
    </body>

</html>
