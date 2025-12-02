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
                <h4 class="card-title ">{{ __('Gestión de usuarios') }}</h4>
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
                  <div class="col-12 text-right">
                    <a href="{{ route('usuario.create') }}" class="btn btn-sm btn-primary">{{ __('Agregar usuario') }}</a>
                  </div>
                </div>
                <div class="table-responsive" >
                  <table class="table" id="usuario">
                    <thead class=" text-primary">
                      <th>
                          {{ __('Nombre') }}
                      </th>
                      <th>
                        {{ __('Email') }}
                      </th>
                      <th>
                        {{ __('Fecha de registro') }}
                      </th>
                      <th>
                        {{ __('rol') }}
                      </th>
                      <th>
                        {{ __('estado') }}
                      </th>
                      <th class="text-right">
                        {{ __('Acciones') }}
                      </th>
                    </thead>
                    <tbody>
                      @foreach($user as $item)
                        <tr>
                          <td>
                            {{ $item->nombre }}
                          </td>
                          <td>
                            {{ $item->email }}
                          </td>
                          <td>
                            {{ $item->created_at->format('Y-m-d') }}
                          </td>
                          <td>
                            {{ $item->rol }}
                          </td>
                          <td>
                            @if($item->activo == 1)
                            <p class="btn btn-success btn-link">Aprobado</p>
                          @else
                          <p class="btn btn-danger btn-link">En espera de aprobacion</p>
                          @endif
                          </td>
                          <td class="td-actions text-right">
                                <a rel="tooltip" class="btn btn-success btn-link" href="{{ route('usuario.show', $item->id) }}" data-original-title="" title="">
                                  <i class="far fa-eye" ></i>
                                    <div class="ripple-container"></div>
                              </a>
                              <form action="{{ route('usuario.destroy', $item->id) }}" method="post">
                                  @csrf
                                  @method('delete')

                                  <a rel="tooltip" class="btn btn-success btn-link" href="{{ route('usuario.edit', $item->id) }}" data-original-title="" title="">
                                    <i class="fas fa-edit"></i>
                                    <div class="ripple-container"></div>
                                  </a>
                                  <button type="button" class="btn btn-danger btn-link" data-original-title="" title="" onclick="confirm('{{ __("¿Estás seguro de que quieres eliminar?") }}') ? this.parentElement.submit() : ''">
                                    <i class="fas fa-trash-alt"></i>
                                      <div class="ripple-container"></div>
                                  </button>
                              </form>
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                  {{ $user->links() }}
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
    var table = $('#usuario').DataTable({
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
