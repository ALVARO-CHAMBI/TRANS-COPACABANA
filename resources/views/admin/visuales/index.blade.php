@extends('adminlte::page')

@section('content')
@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/1.10.23/css/dataTables.bootstrap4.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.7/css/responsive.bootstrap4.min.css">

@stop
  <div class="content">

    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title ">{{ __('Gestión de registros visuales') }}</h4>
                <p class="card-category"> {{ __('') }}</p>
              </div>
              <div class="card-body">
                @if (session('status'))
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="alert alert-success">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                        <span>{{ session('status') }}</span>
                      </div>
                    </div>
                  </div>
                @endif
                <div class="row">
                    <div class="col-md-4"> <!-- Dividimos en dos columnas -->

                    </div>
                    <div class="col-md-4"> <!-- Dividimos en dos columnas -->
                        <!-- Espacio en blanco para alinear con la tabla -->
                    </div>
                     <div class="col-md-4"> <!-- Dividimos en dos columnas -->
                        <div class="form-group">
                            <label for="buscar-fecha">Buscar por Fecha:</label>
                            <input type="date" id="buscar-fecha" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="table-responsive">

                  <table  class="table" id="socio">
                    <thead class=" text-primary">

                      <th>
                        {{ __('Nro') }}
                      </th>
                      <th>
                        {{ __('Nombre') }}
                      </th>

                      <th >
                        {{ __('Fecha') }}
                      </th>
                      <th >
                        {{ __('Hora') }}
                      </th>
                      <th >
                        {{ __('Evento') }}
                      </th>
                    </thead>
                    <tbody>
                      @foreach($datas as $index => $item)
                        @if (!empty($item->user) && !empty($item->user->nombre))
                        <tr>
                            <td>
                            {{ ++$index }}
                            </td>
                            <td>
                            {{ $item->user->nombre }}
                            </td>
                            <td>
                            {{ $item->fecha }}
                            </td>
                            <td>
                            {{ $item->hora }}
                            </td>
                            <td>
                            {{ $item->estado }}
                            </td>
                        </tr>
                        @endif
                      @endforeach
                    </tbody>
                  </table>

                </div>
              </div>
            </div>
        </div>
      </div>
    </div>
  </div>

@endsection
@section('js')
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/responsive.bootstrap4.min.js"></script>
<script>
  $(document).ready(function() {
    var table = $('#socio').DataTable({
      responsive: true,
      autoWidth: false,
      language: {
        "sEmptyTable":     "No hay datos disponibles en la tabla",
        "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
        "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
        "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
        "sInfoPostFix":    "",
        "Showing": "Mostrando",
        "to" : "a",
        "of" : "de",
        "entries" : "entradas",
        "sInfoThousands":  ",",
        "sLengthMenu":     "Mostrar _MENU_ registros",
        "sLoadingRecords": "Cargando...",
        "sProcessing":     "Procesando...",
        "sSearch":         "Buscar:",
        "sZeroRecords":    "No se encontraron registros coincidentes",
        "oPaginate": {
          "sFirst":    "Primero",
          "sLast":     "Último",
          "sNext":     "Siguiente",
          "sPrevious": "Anterior"
        },
        "oAria": {
          "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
          "sSortDescending": ": Activar para ordenar la columna de manera descendente"
        }
      }
    });
    $('#buscar-fecha').on('change', function() {
        var fechaBusqueda = $(this).val();
        table.column(2)
            .search(fechaBusqueda, true, false)
            .draw();
    });
  });
</script>

@stop
