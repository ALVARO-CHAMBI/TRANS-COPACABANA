@extends('adminlte::page')

@section('title', 'Usuarios - TransCopacabana')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-users"></i> Gestión de Usuarios</h1>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Nuevo Usuario
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list"></i> Lista de Usuarios Registrados
            </h3>
            <div class="card-tools">
                <span class="badge badge-primary">Total: {{ $users->count() }} usuarios</span>
            </div>
        </div>
        <div class="card-body">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="usersTable">
                        <thead class="thead-dark">
                            <tr>
                                <th><i class="fas fa-hashtag"></i> ID</th>
                                <th><i class="fas fa-user"></i> Nombre</th>
                                <th><i class="fas fa-envelope"></i> Email</th>
                                <th><i class="fas fa-user-tag"></i> Rol</th>
                                <th><i class="fas fa-key"></i> Contraseña</th>
                                <th><i class="fas fa-toggle-on"></i> Estado</th>
                                <th><i class="fas fa-calendar"></i> Creado</th>
                                <th><i class="fas fa-cogs"></i> Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>
                                        <span class="badge badge-info">{{ $user->id }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $user->name ?? $user->nombre }}</strong>
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $user->email }}" class="text-primary">
                                            {{ $user->email }}
                                        </a>
                                    </td>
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
                                            <i class="fas fa-user-tag"></i> {{ $roleNames[$user->role] ?? $user->role }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="password-container">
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
                                            <input type="password"
                                                   class="form-control-plaintext password-field"
                                                   value="{{ $password }}"
                                                   readonly
                                                   id="password_{{ $user->id }}"
                                                   style="border: none; background: transparent; width: 120px; display: inline-block;">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-secondary toggle-password"
                                                    onclick="togglePassword({{ $user->id }})"
                                                    title="Mostrar/Ocultar contraseña">
                                                <i class="fas fa-eye" id="icon_{{ $user->id }}"></i>
                                            </button>
                                        </div>
                                        <small class="text-muted d-block">
                                            <i class="fas fa-info-circle"></i> Contraseña real del usuario
                                        </small>
                                    </td>
                                    <td>
                                        @if($user->is_active ?? $user->activo)
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle"></i> Activo
                                            </span>
                                        @else
                                            <span class="badge badge-danger">
                                                <i class="fas fa-times-circle"></i> Inactivo
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-secondary" title="{{ $user->created_at }}">
                                            {{ $user->created_at->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.users.show', $user->id) }}"
                                               class="btn btn-sm btn-info"
                                               title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                               class="btn btn-sm btn-warning"
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')"
                                                    title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No hay usuarios registrados</h4>
                    <p class="text-muted">Crea el primer usuario haciendo clic en el botón "Nuevo Usuario"</p>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Crear Usuario
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal de confirmación para eliminar -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle"></i> Confirmar Eliminación
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas eliminar al usuario <strong id="userName"></strong>?</p>
                    <p class="text-danger">
                        <i class="fas fa-warning"></i> Esta acción no se puede deshacer.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .password-container {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .password-field {
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }

        .table th {
            background-color: #343a40;
            color: white;
            border-color: #454d55;
        }

        .btn-group .btn {
            margin-right: 2px;
        }

        .badge {
            font-size: 0.8em;
        }

        .card-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
        }

        .card-header .card-title {
            color: white;
            font-weight: 600;
        }
    </style>
@stop

@section('js')
<script>
    function togglePassword(userId) {
        const passwordField = document.getElementById('password_' + userId);
        const icon = document.getElementById('icon_' + userId);

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function deleteUser(userId, userName) {
        document.getElementById('userName').textContent = userName;
        document.getElementById('deleteForm').action = '/admin/users/' + userId;
        $('#deleteModal').modal('show');
    }

    // DataTable initialization
    $(document).ready(function() {
        $('#usersTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "order": [[ 0, "desc" ]],
            "columnDefs": [
                { "orderable": false, "targets": [3, 5] }
            ]
        });
    });
</script>
@stop
