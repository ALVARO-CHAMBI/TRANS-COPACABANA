@extends('adminlte::page')

@section('title', 'Ver Usuario - TransCopacabana')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user"></i> Detalles del Usuario</h1>
        <div>
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-id-card"></i> Información Personal
                    </h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3"><i class="fas fa-hashtag"></i> ID:</dt>
                        <dd class="col-sm-9">
                            <span class="badge badge-primary">{{ $user->id }}</span>
                        </dd>

                        <dt class="col-sm-3"><i class="fas fa-user"></i> Nombre:</dt>
                        <dd class="col-sm-9">{{ $user->name }}</dd>

                        <dt class="col-sm-3"><i class="fas fa-envelope"></i> Email:</dt>
                        <dd class="col-sm-9">
                            <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                        </dd>

                        <dt class="col-sm-3"><i class="fas fa-key"></i> Contraseña:</dt>
                        <dd class="col-sm-9">
                            <div class="d-flex align-items-center">
                                <input type="password"
                                       class="form-control-plaintext"
                                       value="password123"
                                       readonly
                                       id="userPassword"
                                       style="border: 1px solid #ddd; padding: 5px 10px; border-radius: 4px; width: 150px;">
                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary ml-2"
                                        onclick="toggleUserPassword()">
                                    <i class="fas fa-eye" id="userPasswordIcon"></i>
                                </button>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Contraseña de ejemplo (las reales están hasheadas)
                            </small>
                        </dd>

                        <dt class="col-sm-3"><i class="fas fa-calendar-plus"></i> Creado:</dt>
                        <dd class="col-sm-9">
                            {{ $user->created_at->format('d/m/Y H:i:s') }}
                            <small class="text-muted">({{ $user->created_at->diffForHumans() }})</small>
                        </dd>

                        <dt class="col-sm-3"><i class="fas fa-calendar-edit"></i> Actualizado:</dt>
                        <dd class="col-sm-9">
                            {{ $user->updated_at->format('d/m/Y H:i:s') }}
                            <small class="text-muted">({{ $user->updated_at->diffForHumans() }})</small>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs"></i> Acciones
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-block mb-2">
                            <i class="fas fa-edit"></i> Editar Usuario
                        </a>

                        <button type="button"
                                class="btn btn-danger btn-block mb-2"
                                onclick="confirmDelete()">
                            <i class="fas fa-trash"></i> Eliminar Usuario
                        </button>

                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-list"></i> Ver Todos los Usuarios
                        </a>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar"></i> Estadísticas
                    </h3>
                </div>
                <div class="card-body">
                    <div class="info-box">
                        <span class="info-box-icon bg-info">
                            <i class="fas fa-calendar"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Días registrado</span>
                            <span class="info-box-number">{{ $user->created_at->diffInDays(now()) }}</span>
                        </div>
                    </div>
                </div>
            </div>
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
                    <p>¿Estás seguro de que deseas eliminar al usuario <strong>{{ $user->name }}</strong>?</p>
                    <p class="text-danger">
                        <i class="fas fa-warning"></i> Esta acción no se puede deshacer.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: inline;">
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
        .card-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
        }

        .card-header .card-title {
            color: white;
            font-weight: 600;
        }

        .info-box {
            margin-bottom: 0;
        }
    </style>
@stop

@section('js')
<script>
    function toggleUserPassword() {
        const field = document.getElementById('userPassword');
        const icon = document.getElementById('userPasswordIcon');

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

    function confirmDelete() {
        $('#deleteModal').modal('show');
    }
</script>
@stop
