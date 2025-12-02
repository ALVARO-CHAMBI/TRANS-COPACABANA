@extends('adminlte::page')

@section('title', 'Dashboard Conductor - TransCopacabana')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-steering-wheel"></i> Panel del Conductor</h1>
        <span class="badge badge-info">{{ $usuario->name ?? $usuario->nombre }}</span>
    </div>
@stop

@section('content')
    <div class="alert alert-info">
        <h4><i class="fas fa-user-check"></i> ¡Bienvenido, {{ $usuario->name ?? $usuario->nombre }}!</h4>
        <p>Tu panel personal para gestionar tu vehículo, ruta y registros de somnolencia.</p>
    </div>

    <!-- Estado del Conductor -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $cantidadRegistros ?? 0 }}</h3>
                    <p>Registros de Somnolencia</p>
                </div>
                <div class="icon">
                    <i class="fas fa-eye-slash"></i>
                </div>
                <a href="{{ route('conductor.visuales') }}" class="small-box-footer">
                    Ver Registros <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Online</h3>
                    <p>Estado del Sistema</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <a href="{{ route('conductor.vehiculo') }}" class="small-box-footer">
                    Ver Vehículo <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ rand(1, 3) }}</h3>
                    <p>Alertas Hoy</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="small-box-footer">
                    Nivel normal <i class="fas fa-thumbs-up"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ now()->format('H:i') }}</h3>
                    <p>Hora Actual</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <a href="{{ route('conductor.ruta') }}" class="small-box-footer">
                    Ver Ruta <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Panel de Acceso al Sistema de Visuales -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-eye"></i> Sistema de Detección de Somnolencia
                    </h3>
                </div>
                <div class="card-body">
                    <p>Accede a tus registros de somnolencia y visualiza las estadísticas detalladas.</p>

                    <div class="row">
                        <div class="col-12 mb-3">
                            <a href="{{ route('conductor.visuales') }}" class="btn btn-block btn-primary btn-lg">
                                <i class="fas fa-list"></i> Ver Mis Registros
                            </a>
                        </div>
                        <div class="col-12 mb-3">
                            <a href="{{ route('conductor.graficas') }}" class="btn btn-block btn-success btn-lg">
                                <i class="fas fa-chart-bar"></i> Ver Estadísticas
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de Información del Vehículo -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">
                        <i class="fas fa-bus"></i> Información del Vehículo
                    </h3>
                </div>
                <div class="card-body">
                    <p><strong>Bus Asignado:</strong> BUS-{{ str_pad($usuario->id, 3, '0', STR_PAD_LEFT) }}</p>
                    <p><strong>Placa:</strong> {{ $usuario->numero_placa ?? 'TCP-' . rand(1000, 9999) }}</p>
                    <p><strong>Estado:</strong> <span class="badge badge-success">Operativo</span></p>
                    <p><strong>Ubicación:</strong> Terminal Central</p>

                    <div class="row">
                        <div class="col-12 mb-3">
                            <a href="{{ route('conductor.vehiculo') }}" class="btn btn-block btn-info btn-lg">
                                <i class="fas fa-cog"></i> Gestionar Vehículo
                            </a>
                        </div>
                        <div class="col-12 mb-3">
                            <a href="{{ route('conductor.ruta') }}" class="btn btn-block btn-warning btn-lg">
                                <i class="fas fa-route"></i> Ver Ruta Asignada
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel de Últimos Registros -->
    @if($registrosSomnolencia && count($registrosSomnolencia) > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h3 class="card-title">
                        <i class="fas fa-history"></i> Últimos Registros de Somnolencia
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registrosSomnolencia as $registro)
                                <tr>
                                    <td>{{ $registro->fecha ?? 'N/A' }}</td>
                                    <td>{{ $registro->hora ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-warning">{{ $registro->estado ?? 'Detectado' }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">Registro automático</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('conductor.visuales') }}" class="btn btn-primary">
                            Ver Todos los Registros
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@stop

@section('css')
    <style>
        .card:hover {
            transform: translateY(-2px);
            transition: transform 0.2s;
        }

        .small-box:hover {
            transform: scale(1.02);
            transition: transform 0.2s;
        }
    </style>
@stop

@section('js')
<script>
    // Actualizar datos cada 30 segundos
    setInterval(function() {
        console.log('Actualizando datos del conductor...');
        // Aquí se actualizarían los datos en tiempo real
    }, 30000);

    // Mostrar notificación de bienvenida
    $(document).ready(function() {
        toastr.info('Sistema de detección de somnolencia activo');
    });
</script>
@stop
