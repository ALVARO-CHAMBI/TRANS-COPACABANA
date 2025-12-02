@extends('adminlte::page')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Estadísticas') }}</div>
                <div class="card-body">
                <form action="{{ route('graficas') }}" id="searchForm">
                @csrf
                    <div class="row search_service_item">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="yearPicker">Año:</label>
                                <select name="year" class="form-control" id="yearPicker">
                                    @for ($year = 2023; $year <= 2100; $year++)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="ciNumber">Número de Carnet de Identidad (CI):</label>
                                <input type="text" class="form-control" id="ciNumber" name="ciNumber">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Buscar</button>
                    </div>


                </form>

                    <div class="row d-flex justify-content-between">
                        <div class="col-md-6 col-sm-12 mb-4">
                            <h3>Cantidad de somnolencia por mes</h3>
                            <div class="chart-container" style="max-width: 400px;">
                                <canvas id="solicitudesChart"></canvas>
                            </div>
                            <div>
                                <label for="conductor">Conductor:</label>
                                <input type="text" class="form-control" value="{{$usuario->nombre ?? '0'}}"><br>
                                <label for="ci">CI.:</label>
                                <input type="text" class="form-control" value="{{$usuario->ci ?? '0'}}"><br>
                                <label for="numeroplaca">Numero de placa:</label>
                                <input type="text" class="form-control" value="{{$usuario->numero_placa ?? '0'}}"><br>
                                <label for="cantidad">Cantidad de eventos:</label>
                                <input type="text" class="form-control" value="{{$cantidadEvento}}">
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-4">
                            <h3>Porcentaje de eventos</h3>
                            <div id="legendContainer"></div>
                            <div class="chart-container" style="max-width: 400px;">
                                <canvas id="inscripcionesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/vis/4.21.0/vis.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/vis/4.21.0/vis.min.js"></script>


<script>


    (function($) {
        "use strict";
        $(document).ready(function () {
            $(".search_service_item").on("change",function(){
                $("#search_service_form").submit();
            })
        });
    })(jQuery);



</script>
<script>
$(document).ready(function() {
    $('.table').DataTable();
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'es',
            selectable: true,
            dateClick: function (info) {
                document.getElementById('selectedDate').value = info.dateStr;
            }
        });
        calendar.render();
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>
    var porcentajes = @json($porcentajesPorMes);
    var data = {
        labels: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
        datasets: [{
            label: '',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1,
            data: porcentajes,
        }]
    };

    // Configuración de la gráfica
    var options = {
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                title: {
                    display: true,
                    text: 'Cantidad de eventos'
                }
            }
        }
    };

    // Crear la gráfica de barras
    var ctx = document.getElementById('solicitudesChart').getContext('2d');
    var myBarChart = new Chart(ctx, {
        type: 'bar',
        data: data,
        options: options
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.5.0/chart.min.js" integrity="sha512-asxKqQghC1oBShyhiBwA+YgotaSYKxGP1rcSYTDrB0U6DxwlJjU59B67U8+5/++uFjcuVM8Hh5cokLjZlhm3Vg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-datalabels/2.0.0/chartjs-plugin-datalabels.min.js" integrity="sha512-R/QOHLpV1Ggq22vfDAWYOaMd5RopHrJNMxi8/lJu8Oihwi4Ho4BRFeiMiCefn9rasajKjnx9/fTQ/xkWnkDACg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>


var cantidadesPorMes = @json($porcentajespest);
var etiquetasMeses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
var coloresMeses = ['#FFC107', '#E2E2E2', '#3F51B5', '#4CAF50', '#FF5722', '#9C27B0', '#2196F3', '#673AB7', '#00BCD4', '#8BC34A', '#FF9800', '#CDDC39'];

var sumaTotal = cantidadesPorMes.reduce(function(a, b) { return a + b; }, 0);

// Calcular los porcentajes
var porcentajesPorMes = cantidadesPorMes.map(function(cantidad) {
    return ((cantidad / sumaTotal) * 100).toFixed(2); // Redondear a dos decimales
});

// Verificar si la suma de porcentajes supera el 100% y ajustar si es necesario
var sumaPorcentajes = porcentajesPorMes.reduce(function(a, b) { return parseFloat(a) + parseFloat(b); }, 0);

if (sumaPorcentajes > 100) {
    var exceso = sumaPorcentajes - 100;
    // Restar el exceso al porcentaje más grande
    var maxPorcentaje = Math.max(...porcentajesPorMes);
    var indexMaxPorcentaje = porcentajesPorMes.indexOf(maxPorcentaje.toString());
    porcentajesPorMes[indexMaxPorcentaje] -= exceso;
}
var datasets = [{
    data: porcentajesPorMes,
    backgroundColor: coloresMeses,
    borderWidth: 1
}];

// Configura el gráfico
var ctxInscripciones = document.getElementById('inscripcionesChart').getContext('2d');
var inscripcionesChart = new Chart(ctxInscripciones, {
    plugins: [ChartDataLabels],
    type: 'pie',
    data: {
        labels: etiquetasMeses,
        datasets: [{
            data: cantidadesPorMes,
            backgroundColor: coloresMeses
        }]
    },
    options: {
        plugins: {
            datalabels: {
                anchor: "center",
                formatter: (dato) => dato /100 + "%",
                color: "black",
                font: {
                family: '"Times New Roman", Times, serif',
                size: "12",
                weight: "bold",
                },
            }
        }
    }
});
// Agregar los porcentajes directamente al gráfico de pastel
var segments = inscripcionesChart.getDatasetMeta(0).data;
segments.forEach((segment, i) => {
    var porcentaje = porcentajesPorMes[i] + '%';
    var centerX = segment.getCenterPoint().x;
    var centerY = segment.getCenterPoint().y;
    ctxInscripciones.fillText(porcentaje, centerX, centerY);
});

</script>
@endsection
