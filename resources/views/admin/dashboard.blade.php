@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <div class="alert alert-success">
        <h4><i class="fas fa-check-circle"></i> ¡Bienvenido, {{ auth()->user()->name ?? auth()->user()->nombre }}!</h4>
        <p>Has iniciado sesión como <strong>Administrador</strong> en el sistema TransCopacabana.</p>
    </div>

    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ \App\Models\User::count() }}</h3>
                    <p>Total Usuarios</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('admin.users.index') }}" class="small-box-footer">
                    Ver usuarios <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ \App\Models\User::where('is_active', true)->orWhere('activo', true)->count() }}</h3>
                    <p>Usuarios Activos</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <a href="{{ route('admin.users.index') }}" class="small-box-footer">
                    Ver detalles <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ \App\Models\User::where('role', 'conductor')->count() }}</h3>
                    <p>Conductores</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-hard-hat"></i>
                </div>
                <a href="{{ route('admin.users.index') }}" class="small-box-footer">
                    Ver conductores <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ \App\Models\User::where('role', 'supervisor')->count() }}</h3>
                    <p>Supervisores</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <a href="{{ route('admin.users.index') }}" class="small-box-footer">
                    Ver supervisores <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-key"></i> Gestión de Usuarios y Contraseñas
                    </h3>
                </div>
                <div class="card-body">
                    <p>Administra todos los usuarios del sistema y visualiza sus contraseñas.</p>
                    <div class="btn-group w-100">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-info">
                            <i class="fas fa-users"></i> Ver Usuarios
                        </a>
                        <a href="{{ route('admin.users.credentials') }}" class="btn btn-warning">
                            <i class="fas fa-key"></i> Ver Contraseñas
                        </a>
                        <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Nuevo Usuario
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i> Usuarios Creados
                    </h3>
                </div>
                <div class="card-body">
                    <p>El sistema incluye los siguientes usuarios de prueba:</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-shield-alt text-danger"></i> <strong>Admin:</strong> admin@transcopa.com</li>
                        <li><i class="fas fa-user-tie text-warning"></i> <strong>Supervisor:</strong> supervisor@transcopa.com</li>
                        <li><i class="fas fa-hard-hat text-info"></i> <strong>Conductor 1:</strong> conductor1@transcopa.com</li>
                        <li><i class="fas fa-hard-hat text-info"></i> <strong>Conductor 2:</strong> conductor2@transcopa.com</li>
                        <li><i class="fas fa-user text-secondary"></i> <strong>Usuario:</strong> usuario@transcopa.com</li>
                    </ul>
                    <small class="text-muted">Haz clic en "Ver Contraseñas" para ver las credenciales completas.</small>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Agregar evento click al botón de logout
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();

            // Crear formulario de logout dinámicamente
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("logout") }}';
            form.style.display = 'none';

            // Agregar token CSRF
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = csrfToken.getAttribute('content');
                form.appendChild(tokenInput);
            }

            // Agregar formulario al DOM y enviarlo
            document.body.appendChild(form);
            form.submit();
        });
    }
});
</script>
@stop
