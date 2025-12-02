@extends('adminlte::page')

@section('title', 'Dashboard Supervisor - TransCopacabana')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user-tie"></i> Panel de Supervisor</h1>
        <span class="badge badge-warning">{{ auth()->user()->name ?? auth()->user()->nombre }}</span>
    </div>
@stop

@section('content')
    <div class="alert alert-info">
        <h4><i class="fas fa-info-circle"></i> Bienvenido, Supervisor</h4>
        <p>Desde este panel puedes monitorear conductores, revisar reportes de somnolencia y gestionar las operaciones de transporte.</p>
    </div>

    <!-- Estadísticas del Supervisor -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $conductores }}</h3>
                    <p>Conductores Activos</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('supervisor.conductores') }}" class="small-box-footer">
                    Ver conductores <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>12</h3>
                    <p>Alertas de Somnolencia</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <a href="{{ route('supervisor.reportes') }}" class="small-box-footer">
                    Ver alertas <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>25</h3>
                    <p>Vehículos en Ruta</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bus"></i>
                </div>
                <a href="{{ route('supervisor.vehiculos') }}" class="small-box-footer">
                    Ver vehículos <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>3</h3>
                    <p>Incidentes Hoy</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <a href="{{ route('supervisor.reportes') }}" class="small-box-footer">
                    Ver incidentes <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Panel de Monitoreo en Tiempo Real -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-eye"></i> Monitoreo en Tiempo Real
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Conductor</th>
                                    <th>Vehículo</th>
                                    <th>Estado</th>
                                    <th>Última Actividad</th>
                                    <th>Nivel Somnolencia</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($conductoresActivos as $conductor)
                                <tr>
                                    <td>
                                        <strong>{{ $conductor->name ?? $conductor->nombre }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">BUS-{{ str_pad($conductor->id, 3, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">
                                            <i class="fas fa-circle"></i> En Ruta
                                        </span>
                                    </td>
                                    <td>
                                        <small>{{ now()->subMinutes(rand(1, 30))->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        @php $nivel = rand(1, 10); @endphp
                                        @if($nivel <= 3)
                                            <span class="badge badge-success">Normal</span>
                                        @elseif($nivel <= 6)
                                            <span class="badge badge-warning">Precaución</span>
                                        @else
                                            <span class="badge badge-danger">Alerta</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('supervisor.monitoreo') }}" class="btn btn-primary">
                            <i class="fas fa-desktop"></i> Ir a Monitoreo Completo
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de Alertas Recientes -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h3 class="card-title">
                        <i class="fas fa-bell"></i> Alertas Recientes
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="time-label">
                            <span class="bg-red">Hoy</span>
                        </div>

                        <div>
                            <i class="fas fa-exclamation-triangle bg-yellow"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 2 min</span>
                                <h3 class="timeline-header">Alerta de Somnolencia</h3>
                                <div class="timeline-body">
                                    Juan Carlos - Bus 001 presenta signos de somnolencia en Ruta Norte
                                </div>
                            </div>
                        </div>

                        <div>
                            <i class="fas fa-info-circle bg-blue"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 15 min</span>
                                <h3 class="timeline-header">Conductor Conectado</h3>
                                <div class="timeline-body">
                                    María Elena inició turno en Bus 003
                                </div>
                            </div>
                        </div>

                        <div>
                            <i class="fas fa-exclamation-circle bg-red"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 1 hora</span>
                                <h3 class="timeline-header">Incidente Reportado</h3>
                                <div class="timeline-body">
                                    Parada no programada en Ruta Centro por emergencia médica
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel de Acciones Rápidas -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h3 class="card-title">
                        <i class="fas fa-tachometer-alt"></i> Acciones Rápidas
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('supervisor.conductores') }}" class="btn btn-block btn-info btn-lg">
                                <i class="fas fa-users"></i><br>
                                Gestionar Conductores
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('supervisor.reportes') }}" class="btn btn-block btn-warning btn-lg">
                                <i class="fas fa-chart-line"></i><br>
                                Ver Reportes
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('supervisor.vehiculos') }}" class="btn btn-block btn-success btn-lg">
                                <i class="fas fa-bus"></i><br>
                                Estado Vehículos
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('supervisor.monitoreo') }}" class="btn btn-block btn-danger btn-lg">
                                <i class="fas fa-desktop"></i><br>
                                Centro de Monitoreo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .timeline {
            position: relative;
            margin: 0 0 30px 0;
            padding: 0;
            list-style: none;
        }

        .timeline:before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #ddd;
            left: 31px;
            margin: 0;
            border-radius: 2px;
        }

        .timeline > div {
            margin-bottom: 15px;
            position: relative;
        }

        .timeline > div > .timeline-item {
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
            border-radius: 3px;
            margin-top: 0;
            background: #fff;
            color: #444;
            margin-left: 60px;
            margin-right: 15px;
            padding: 0;
            position: relative;
        }

        .timeline > div > .fa,
        .timeline > div > .fas,
        .timeline > div > .far,
        .timeline > div > .fab,
        .timeline > div > .fal,
        .timeline > div > .fad,
        .timeline > div > .svg-inline--fa {
            width: 30px;
            height: 30px;
            font-size: 15px;
            line-height: 30px;
            position: absolute;
            color: #666;
            background: #d2d6de;
            border-radius: 50%;
            text-align: center;
            left: 18px;
            top: 0;
        }

        .bg-yellow {
            background-color: #f39c12 !important;
            color: #fff !important;
        }

        .bg-blue {
            background-color: #3c8dbc !important;
            color: #fff !important;
        }

        .bg-red {
            background-color: #dd4b39 !important;
            color: #fff !important;
        }

        .timeline-header {
            margin: 0;
            color: #555;
            border-bottom: 1px solid #f4f4f4;
            padding: 10px;
            font-weight: 600;
            font-size: 16px;
        }

        .timeline-body,
        .timeline-footer {
            padding: 10px;
        }

        .time {
            color: #999;
            float: right;
            padding: 10px;
            font-size: 12px;
        }
    </style>
@stop

@section('js')
<script>
    // Actualizar datos cada 30 segundos
    setInterval(function() {
        // Aquí puedes agregar código para actualizar datos en tiempo real
        console.log('Actualizando datos del supervisor...');
    }, 30000);
</script>
@stop
