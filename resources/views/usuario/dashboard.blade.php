@extends('adminlte::page')

@section('title', 'Dashboard Usuario - TransCopacabana')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user"></i> Panel de Usuario</h1>
        <span class="badge badge-secondary">{{ auth()->user()->name ?? auth()->user()->nombre }}</span>
    </div>
@stop

@section('content')
    <div class="alert alert-info">
        <h4><i class="fas fa-info-circle"></i> ¡Bienvenido, {{ auth()->user()->name ?? auth()->user()->nombre }}!</h4>
        <p>Desde este panel puedes consultar información sobre el servicio de transporte y reportar incidencias.</p>
    </div>

    <!-- Información del Servicio -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ rand(45, 80) }}</h3>
                    <p>Buses en Servicio</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bus"></i>
                </div>
                <div class="small-box-footer">
                    Estado actual <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ rand(15, 25) }}</h3>
                    <p>Rutas Activas</p>
                </div>
                <div class="icon">
                    <i class="fas fa-route"></i>
                </div>
                <div class="small-box-footer">
                    Operando normalmente <i class="fas fa-thumbs-up"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ rand(5, 15) }}</h3>
                    <p>Tiempo Promedio</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="small-box-footer">
                    Minutos de espera <i class="fas fa-hourglass-half"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ rand(95, 99) }}%</h3>
                    <p>Satisfacción</p>
                </div>
                <div class="icon">
                    <i class="fas fa-smile"></i>
                </div>
                <div class="small-box-footer">
                    Calidad del servicio <i class="fas fa-star"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Panel de Información de Rutas -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-map"></i> Estado de Rutas en Tiempo Real
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ruta</th>
                                    <th>Destino</th>
                                    <th>Próximo Bus</th>
                                    <th>Estado</th>
                                    <th>Tiempo Estimado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(['A - Norte', 'B - Sur', 'C - Centro', 'D - Este', 'E - Oeste'] as $index => $ruta)
                                <tr>
                                    <td>
                                        <strong>Ruta {{ $ruta }}</strong>
                                    </td>
                                    <td>{{ ['Zona Norte', 'Zona Sur', 'Centro Histórico', 'Zona Este', 'Zona Oeste'][$index] }}</td>
                                    <td>
                                        <span class="badge badge-info">BUS-{{ str_pad($index + 101, 3, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td>
                                        @php $status = rand(1, 3); @endphp
                                        @if($status == 1)
                                            <span class="badge badge-success">Normal</span>
                                        @elseif($status == 2)
                                            <span class="badge badge-warning">Retraso</span>
                                        @else
                                            <span class="badge badge-info">En Ruta</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ rand(5, 20) }} min</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de Noticias y Avisos -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h3 class="card-title">
                        <i class="fas fa-bullhorn"></i> Avisos Importantes
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="time-label">
                            <span class="bg-blue">Hoy</span>
                        </div>

                        <div>
                            <i class="fas fa-info-circle bg-blue"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 2 horas</span>
                                <h3 class="timeline-header">Nuevo Sistema de Monitoreo</h3>
                                <div class="timeline-body">
                                    Se ha implementado un sistema avanzado de detección de somnolencia para mayor seguridad.
                                </div>
                            </div>
                        </div>

                        <div>
                            <i class="fas fa-exclamation-triangle bg-yellow"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 1 día</span>
                                <h3 class="timeline-header">Mantenimiento Programado</h3>
                                <div class="timeline-body">
                                    Este domingo habrá mantenimiento en la Ruta C de 6:00 AM a 10:00 AM.
                                </div>
                            </div>
                        </div>

                        <div>
                            <i class="fas fa-star bg-green"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 3 días</span>
                                <h3 class="timeline-header">Mejoras en el Servicio</h3>
                                <div class="timeline-body">
                                    Nuevos buses con tecnología GPS y cámaras de seguridad.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel de Información de Contacto y Emergencias -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title">
                        <i class="fas fa-phone"></i> Contacto y Emergencias
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <h5><i class="fas fa-headset text-primary"></i> Atención al Cliente</h5>
                            <p><strong>Teléfono:</strong> <a href="tel:+591-123-4567">+591 123-4567</a></p>
                            <p><strong>WhatsApp:</strong> <a href="https://wa.me/591123456789">+591 123-456-789</a></p>
                            <p><strong>Email:</strong> <a href="mailto:info@transcopa.com">info@transcopa.com</a></p>
                        </div>
                        <div class="col-6">
                            <h5><i class="fas fa-exclamation-triangle text-danger"></i> Emergencias</h5>
                            <p><strong>Línea de Emergencia:</strong><br><a href="tel:911" class="btn btn-danger btn-sm">📞 911</a></p>
                            <p><strong>Emergencias TransCopacabana:</strong><br><a href="tel:+591-800-12345" class="btn btn-warning btn-sm">📞 800-12345</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">
                        <i class="fas fa-flag"></i> Reportar Incidencia
                    </h3>
                </div>
                <div class="card-body">
                    <p>¿Has observado algún problema en el servicio? Repórtalo aquí:</p>

                    <form>
                        <div class="form-group">
                            <label for="incidencia">Tipo de Incidencia:</label>
                            <select class="form-control" id="incidencia">
                                <option>Retraso en el servicio</option>
                                <option>Conductor con signos de fatiga</option>
                                <option>Vehículo en mal estado</option>
                                <option>Conducta inapropiada</option>
                                <option>Otro</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="descripcion">Descripción:</label>
                            <textarea class="form-control" id="descripcion" rows="3" placeholder="Describe la incidencia..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="ruta">Ruta/Bus:</label>
                            <input type="text" class="form-control" id="ruta" placeholder="Ej: Ruta A, Bus 101">
                        </div>

                        <button type="submit" class="btn btn-warning btn-block">
                            <i class="fas fa-paper-plane"></i> Enviar Reporte
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel de Horarios -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt"></i> Horarios de Servicio
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <h6><strong>Lunes a Viernes</strong></h6>
                            <p>5:00 AM - 11:00 PM</p>
                        </div>
                        <div class="col-md-2">
                            <h6><strong>Sábados</strong></h6>
                            <p>6:00 AM - 10:00 PM</p>
                        </div>
                        <div class="col-md-2">
                            <h6><strong>Domingos</strong></h6>
                            <p>7:00 AM - 9:00 PM</p>
                        </div>
                        <div class="col-md-3">
                            <h6><strong>Frecuencia</strong></h6>
                            <p>Cada 10-15 minutos en hora pico<br>Cada 20-30 minutos en hora normal</p>
                        </div>
                        <div class="col-md-3">
                            <h6><strong>Tarifas</strong></h6>
                            <p>Adulto: Bs. 2.50<br>Estudiante: Bs. 1.50<br>Adulto Mayor: Bs. 1.00</p>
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
        .timeline > div > .fas {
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

        .bg-green {
            background-color: #00a65a !important;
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

        .timeline-body {
            padding: 10px;
        }

        .time {
            color: #999;
            float: right;
            padding: 10px;
            font-size: 12px;
        }

        .card:hover {
            transform: translateY(-2px);
            transition: transform 0.2s;
        }
    </style>
@stop

@section('js')
<script>
    // Manejar envío de reporte
    $('form').submit(function(e) {
        e.preventDefault();

        toastr.success('¡Reporte enviado exitosamente! Gracias por tu colaboración.');
        this.reset();
    });

    // Actualizar información cada minuto
    setInterval(function() {
        console.log('Actualizando información del servicio...');
        // Aquí se actualizarían los datos en tiempo real
    }, 60000);
</script>
@stop
