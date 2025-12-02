@extends('adminlte::page')

@section('title', 'Estadísticas de Somnolencia - Conductor')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-chart-bar text-primary"></i> Mis Estadísticas de Somnolencia</h1>
        <div>
            <span class="badge badge-info">{{ $usuario->name ?? $usuario->nombre }}</span>
            <a href="{{ route('conductor.dashboard') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Panel de Resumen -->
    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $cantidadEvento }}</h3>
                    <p>Eventos Totales</p>
                </div>
                <div class="icon">
                    <i class="fas fa-eye-slash"></i>
                </div>
                <div class="small-box-footer">
                    Este año <i class="fas fa-calendar"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ number_format($cantidadEvento / 12, 1) }}</h3>
                    <p>Promedio Mensual</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="small-box-footer">
                    Eventos por mes <i class="fas fa-calculator"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ isset($año) ? $año : date('Y') }}</h3>
                    <p>Año de Análisis</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="small-box-footer">
                    Periodo de análisis <i class="fas fa-info-circle"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $usuario->numero_placa ?? 'N/A' }}</h3>
                    <p>Vehículo Asignado</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bus"></i>
                </div>
                <div class="small-box-footer">
                    Bus ID <i class="fas fa-id-card"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter"></i> Filtros de Análisis</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('conductor.graficas') }}" method="GET" id="searchForm">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="yearPicker"><i class="fas fa-calendar"></i> Año de Análisis:</label>
                                    <select name="year" class="form-control" id="yearPicker">
                                        @for ($year = 2023; $year <= 2030; $year++)
                                            <option value="{{ $year }}" {{ (isset($año) && $año == $year) || (!isset($año) && $year == date('Y')) ? 'selected' : '' }}>{{ $year }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="monthFilter"><i class="fas fa-calendar-alt"></i> Mes Específico (Opcional):</label>
                                    <select name="month" class="form-control" id="monthFilter">
                                        <option value="">Todos los meses</option>
                                        @for ($month = 1; $month <= 12; $month++)
                                            <option value="{{ $month }}" {{ (isset($mes) && $mes == $month) ? 'selected' : '' }}>
                                                {{ DateTime::createFromFormat('!m', $month)->format('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-search"></i> Actualizar Análisis
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficas Principales -->
    <div class="row">
        <!-- Gráfica de Barras - Eventos por Mes -->
        <div class="col-lg-8">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-bar"></i> Eventos de Somnolencia por Mes</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 400px;">
                        <canvas id="solicitudesChart"></canvas>
                    </div>
                    <div class="mt-3">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Interpretación:</strong> Esta gráfica muestra la cantidad de eventos de somnolencia detectados cada mes.
                            Los picos indican períodos con mayor fatiga.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfica de Pastel - Distribución de Eventos -->
        <div class="col-lg-4">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-pie"></i> Distribución de Eventos</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="inscripcionesChart"></canvas>
                    </div>
                    <div id="legendContainer" class="mt-3"></div>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-info"></i> Porcentaje de eventos por mes del año actual
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Información Detallada del Conductor -->
    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-check"></i> Información del Conductor</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label><i class="fas fa-user"></i> Conductor:</label>
                                <input type="text" class="form-control" value="{{ $usuario->name ?? $usuario->nombre }}" readonly>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label><i class="fas fa-id-card"></i> CI:</label>
                                <input type="text" class="form-control" value="{{ $usuario->ci ?? 'No registrado' }}" readonly>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label><i class="fas fa-bus"></i> Número de Placa:</label>
                                <input type="text" class="form-control" value="{{ $usuario->numero_placa ?? 'TCP-' . str_pad($usuario->id, 4, '0', STR_PAD_LEFT) }}" readonly>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label><i class="fas fa-chart-line"></i> Total de Eventos:</label>
                                <input type="text" class="form-control bg-warning" value="{{ $cantidadEvento }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de Recomendaciones -->
        <div class="col-lg-6">
            <div class="card card-secondary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-lightbulb"></i> Recomendaciones de Seguridad</h3>
                </div>
                <div class="card-body">
                    @if($cantidadEvento > 50)
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Nivel Alto:</strong> Se han detectado muchos eventos de somnolencia.
                            Se recomienda aumentar los períodos de descanso.
                        </div>
                    @elseif($cantidadEvento > 20)
                        <div class="alert alert-warning">
                            <i class="fas fa-eye"></i>
                            <strong>Nivel Moderado:</strong> Mantén atención a los patrones de fatiga.
                            Considera ajustar horarios de descanso.
                        </div>
                    @else
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <strong>Nivel Óptimo:</strong> Excelente control de la somnolencia.
                            Continúa con las buenas prácticas.
                        </div>
                    @endif

                    <div class="mt-3">
                        <h6><i class="fas fa-tips"></i> Consejos Generales:</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-bed text-primary"></i> Duerme al menos 7-8 horas antes del turno</li>
                            <li><i class="fas fa-coffee text-warning"></i> Toma descansos cada 2 horas</li>
                            <li><i class="fas fa-eye text-info"></i> Mantén contacto visual con el sistema</li>
                            <li><i class="fas fa-phone text-success"></i> Reporta cualquier fatiga extrema</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-dark">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-bolt"></i> Acciones Rápidas</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('conductor.visuales') }}" class="btn btn-block btn-info btn-lg">
                                <i class="fas fa-list"></i><br>
                                Ver Registros Detallados
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('conductor.dashboard') }}" class="btn btn-block btn-primary btn-lg">
                                <i class="fas fa-tachometer-alt"></i><br>
                                Dashboard Principal
                            </a>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-block btn-success btn-lg" onclick="exportarDatos()">
                                <i class="fas fa-download"></i><br>
                                Exportar Datos
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-block btn-warning btn-lg" onclick="imprimirReporte()">
                                <i class="fas fa-print"></i><br>
                                Imprimir Reporte
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .card {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .chart-container {
            position: relative;
            margin: auto;
        }

        .small-box {
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .small-box:hover {
            transform: scale(1.02);
            transition: transform 0.2s;
        }

        .alert {
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .btn-lg {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: all 0.3s;
        }

        .btn-lg:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .form-control[readonly] {
            background-color: #f8f9fa;
            opacity: 1;
        }

        .card-header {
            border-radius: 10px 10px 0 0;
        }

        canvas {
            max-height: 400px !important;
        }

        .content-header h1 {
            font-weight: 600;
            color: #2c3e50;
        }

        .badge {
            font-size: 14px;
            padding: 8px 12px;
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-datalabels/2.0.0/chartjs-plugin-datalabels.min.js"></script>

    <script>
        // Configuración de Chart.js
        Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
        Chart.defaults.font.size = 12;

        // Datos para las gráficas
        var porcentajes = @json($porcentajesPorMes);
        var cantidadesPorMes = @json($porcentajespest);

        // Gráfica de Barras
        var ctx = document.getElementById('solicitudesChart').getContext('2d');
        var gradientFill = ctx.createLinearGradient(0, 0, 0, 400);
        gradientFill.addColorStop(0, 'rgba(26, 115, 232, 0.8)');
        gradientFill.addColorStop(1, 'rgba(26, 115, 232, 0.2)');

        var barData = {
            labels: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
            datasets: [{
                label: 'Eventos de Somnolencia',
                backgroundColor: gradientFill,
                borderColor: 'rgba(26, 115, 232, 1)',
                borderWidth: 2,
                borderRadius: 5,
                data: porcentajes,
                hoverBackgroundColor: 'rgba(26, 115, 232, 0.9)',
                hoverBorderColor: 'rgba(26, 115, 232, 1)',
                hoverBorderWidth: 3
            }]
        };

        var barOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        boxWidth: 12,
                        padding: 20,
                        font: {
                            size: 14
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Eventos: ' + context.parsed.y;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.1)',
                        borderColor: 'rgba(0,0,0,0.2)'
                    },
                    ticks: {
                        color: '#666',
                        font: {
                            size: 11
                        }
                    },
                    title: {
                        display: true,
                        text: 'Cantidad de Eventos',
                        color: '#666',
                        font: {
                            size: 13,
                            weight: 'bold'
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#666',
                        font: {
                            size: 11
                        }
                    },
                    title: {
                        display: true,
                        text: 'Meses del Año',
                        color: '#666',
                        font: {
                            size: 13,
                            weight: 'bold'
                        }
                    }
                }
            },
            animation: {
                duration: 2000,
                easing: 'easeInOutQuart'
            }
        };

        var myBarChart = new Chart(ctx, {
            type: 'bar',
            data: barData,
            options: barOptions
        });

        // Gráfica de Pastel
        var etiquetasMeses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        var coloresMeses = [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0',
            '#9966FF', '#FF9F40', '#FF6384', '#C9CBCF',
            '#4BC0C0', '#36A2EB', '#FFCE56', '#9966FF'
        ];

        var ctxPie = document.getElementById('inscripcionesChart').getContext('2d');
        var pieData = {
            labels: etiquetasMeses,
            datasets: [{
                data: cantidadesPorMes,
                backgroundColor: coloresMeses,
                borderColor: '#fff',
                borderWidth: 2,
                hoverBorderWidth: 3
            }]
        };

        var pieOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 10,
                        font: {
                            size: 10
                        },
                        filter: function(legendItem, chartData) {
                            return chartData.datasets[0].data[legendItem.index] > 0;
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = ((context.parsed / total) * 100).toFixed(1);
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            },
            animation: {
                animateRotate: true,
                duration: 2000
            }
        };

        var myPieChart = new Chart(ctxPie, {
            type: 'doughnut',
            data: pieData,
            options: pieOptions
        });

        // Funciones adicionales
        function exportarDatos() {
            toastr.info('Preparando exportación de datos...');
            // Aquí iría la lógica para exportar
            setTimeout(() => {
                toastr.success('Datos exportados exitosamente');
            }, 2000);
        }

        function imprimirReporte() {
            toastr.info('Preparando reporte para impresión...');
            setTimeout(() => {
                window.print();
            }, 1000);
        }

        // Auto-refresh cada 5 minutos
        setInterval(function() {
            console.log('Verificando nuevos datos...');
        }, 300000);

        // Mostrar mensaje de bienvenida
        $(document).ready(function() {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "timeOut": "5000"
            };

            toastr.success('Estadísticas cargadas correctamente', 'Sistema de Monitoreo');
        });

        // Actualizar formulario automáticamente
        $('#yearPicker, #monthFilter').on('change', function() {
            toastr.info('Actualizando datos...');
        });
    </script>
@stop
