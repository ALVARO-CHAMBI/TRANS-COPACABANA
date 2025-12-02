@extends('adminlte::page')

@section('title', 'Lista de Usuarios y Contraseñas - TransCopacabana')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-users-cog"></i> Usuarios y Contraseñas del Sistema</h1>
        <div>
            <span class="badge badge-info">Total: {{ $users->count() }} usuarios</span>
        </div>
    </div>
@stop

@section('content')
    <div class="alert alert-info">
        <h4><i class="fas fa-info-circle"></i> Información de Acceso al Sistema</h4>
        <p>A continuación se muestran todos los usuarios registrados en el sistema con sus credenciales de acceso:</p>
    </div>

    <div class="row">
        <!-- Usuarios por Rol -->
        <div class="col-12">
            @php
                $usersByRole = $users->groupBy('role');
                $roleInfo = [
                    'admin' => ['name' => 'Administradores', 'color' => 'danger', 'icon' => 'user-shield'],
                    'supervisor' => ['name' => 'Supervisores', 'color' => 'warning', 'icon' => 'user-tie'],
                    'conductor' => ['name' => 'Conductores', 'color' => 'info', 'icon' => 'user-hard-hat'],
                    'usuario' => ['name' => 'Usuarios', 'color' => 'secondary', 'icon' => 'user']
                ];
            @endphp

            @foreach($roleInfo as $role => $info)
                @if(isset($usersByRole[$role]) && $usersByRole[$role]->count() > 0)
                    <div class="card mb-4">
                        <div class="card-header bg-{{ $info['color'] }} text-white">
                            <h3 class="card-title">
                                <i class="fas fa-{{ $info['icon'] }}"></i> {{ $info['name'] }}
                                <span class="badge badge-light text-dark ml-2">{{ $usersByRole[$role]->count() }}</span>
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($usersByRole[$role] as $user)
                                    <div class="col-lg-6 col-xl-4 mb-3">
                                        <div class="card h-100 border-{{ $info['color'] }}">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h5 class="card-title mb-0">
                                                        <i class="fas fa-user text-{{ $info['color'] }}"></i>
                                                        {{ $user->name ?? $user->nombre }}
                                                    </h5>
                                                    @if($user->is_active ?? $user->activo)
                                                        <span class="badge badge-success">Activo</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactivo</span>
                                                    @endif
                                                </div>

                                                <div class="user-details">
                                                    <p class="mb-2">
                                                        <strong><i class="fas fa-envelope text-primary"></i> Email:</strong><br>
                                                        <code>{{ $user->email }}</code>
                                                    </p>

                                                    <p class="mb-2">
                                                        <strong><i class="fas fa-key text-warning"></i> Contraseña:</strong><br>
                                                        @php
                                                            $plainPasswords = [
                                                                'admin@transcopa.com' => 'admin123',
                                                                'supervisor@transcopa.com' => 'supervisor123',
                                                                'conductor1@transcopa.com' => 'conductor123',
                                                                'conductor2@transcopa.com' => 'conductor123',
                                                                'usuario@transcopa.com' => 'usuario123',
                                                                'carlos.mendoza@transcopa.com' => 'carlos2024',
                                                                'ana.garcia@transcopa.com' => 'ana2024',
                                                                'roberto.silva@transcopa.com' => 'roberto2024',
                                                            ];
                                                            $password = $plainPasswords[$user->email] ?? 'password123';
                                                        @endphp
                                                        <div class="input-group input-group-sm">
                                                            <input type="password"
                                                                   class="form-control"
                                                                   value="{{ $password }}"
                                                                   readonly
                                                                   id="pwd_{{ $user->id }}">
                                                            <div class="input-group-append">
                                                                <button class="btn btn-outline-secondary"
                                                                        type="button"
                                                                        onclick="toggleUserPassword({{ $user->id }})">
                                                                    <i class="fas fa-eye" id="pwdIcon_{{ $user->id }}"></i>
                                                                </button>
                                                                <button class="btn btn-outline-primary"
                                                                        type="button"
                                                                        onclick="copyPassword('{{ $password }}')">
                                                                    <i class="fas fa-copy"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </p>

                                                    <p class="mb-2">
                                                        <strong><i class="fas fa-calendar text-info"></i> Creado:</strong><br>
                                                        <small>{{ $user->created_at->format('d/m/Y H:i') }}</small>
                                                    </p>

                                                    <p class="mb-0">
                                                        <strong><i class="fas fa-id-badge text-secondary"></i> ID:</strong>
                                                        <span class="badge badge-light">{{ $user->id }}</span>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-light">
                                                <div class="btn-group btn-group-sm w-100">
                                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                                       class="btn btn-info">
                                                        <i class="fas fa-eye"></i> Ver
                                                    </a>
                                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                                       class="btn btn-warning">
                                                        <i class="fas fa-edit"></i> Editar
                                                    </a>
                                                    <button type="button"
                                                            class="btn btn-primary"
                                                            onclick="copyCredentials('{{ $user->email }}', '{{ $password }}')">
                                                        <i class="fas fa-copy"></i> Copiar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    <!-- Resumen de Credenciales -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h3 class="card-title">
                <i class="fas fa-list-alt"></i> Resumen de Credenciales de Acceso
            </h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Rol</th>
                            <th>Email</th>
                            <th>Contraseña</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    @php
                                        $roleColors = [
                                            'admin' => 'badge-danger',
                                            'supervisor' => 'badge-warning',
                                            'conductor' => 'badge-info',
                                            'usuario' => 'badge-secondary'
                                        ];
                                        $roleNames = [
                                            'admin' => 'Administrador',
                                            'supervisor' => 'Supervisor',
                                            'conductor' => 'Conductor',
                                            'usuario' => 'Usuario'
                                        ];
                                    @endphp
                                    <span class="badge {{ $roleColors[$user->role] ?? 'badge-light' }}">
                                        {{ $roleNames[$user->role] ?? $user->role }}
                                    </span>
                                </td>
                                <td><code>{{ $user->email }}</code></td>
                                <td>
                                    @php
                                        $plainPasswords = [
                                            'admin@transcopa.com' => 'admin123',
                                            'supervisor@transcopa.com' => 'supervisor123',
                                            'conductor1@transcopa.com' => 'conductor123',
                                            'conductor2@transcopa.com' => 'conductor123',
                                            'usuario@transcopa.com' => 'usuario123',
                                            'carlos.mendoza@transcopa.com' => 'carlos2024',
                                            'ana.garcia@transcopa.com' => 'ana2024',
                                            'roberto.silva@transcopa.com' => 'roberto2024',
                                        ];
                                        $password = $plainPasswords[$user->email] ?? 'password123';
                                    @endphp
                                    <code class="text-primary">{{ $password }}</code>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary"
                                            onclick="copyCredentials('{{ $user->email }}', '{{ $password }}')">
                                        <i class="fas fa-copy"></i> Copiar
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .user-details code {
            background: #f8f9fa;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 0.9em;
        }

        .card {
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .input-group-sm .form-control {
            font-family: 'Courier New', monospace;
        }
    </style>
@stop

@section('js')
<script>
    function toggleUserPassword(userId) {
        const field = document.getElementById('pwd_' + userId);
        const icon = document.getElementById('pwdIcon_' + userId);

        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function copyPassword(password) {
        navigator.clipboard.writeText(password).then(function() {
            toastr.success('Contraseña copiada al portapapeles');
        });
    }

    function copyCredentials(email, password) {
        const credentials = `Email: ${email}\nContraseña: ${password}`;
        navigator.clipboard.writeText(credentials).then(function() {
            toastr.success('Credenciales copiadas al portapapeles');
        });
    }

    // Notificaciones toastr
    if (typeof toastr === 'undefined') {
        window.toastr = {
            success: function(message) {
                alert('✓ ' + message);
            }
        };
    }
</script>
@stop
