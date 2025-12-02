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
                <h4 class="card-title ">{{ __('Gestionar Ciudad') }}</h4>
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
                    <a href="{{ route('ciudad.create') }}" class="btn btn-sm btn-primary">{{ __('Agregar Ciudad') }}</a>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table"  id="ciudad">
                    <thead class=" text-primary">
                      <th>
                          {{ __('Nombre') }}
                      </th>
                      <th>
                        {{ __('Descripción') }}
                      </th>
                      <th>
                        {{ __('Pais') }}
                      </th>
                      <th class="text-right">
                        {{ __('Acciones') }}
                      </th>
                    </thead>
                    <tbody>
                      @foreach($ciudads as $item)
                        <tr>
                          <td>
                            {{ $item->nombre }}
                          </td>
                          <td>
                            {{ $item->descripcion }}
                          </td>
                          <td>
                            {{ $item->pai->nombre }}
                          </td>
                          <td class="td-actions text-right">
                                <a rel="tooltip" class="btn btn-success btn-link" href="{{ route('ciudad.show', $item->id) }}" data-original-title="" title="">
                                  <i class="far fa-eye" ></i>
                                    <div class="ripple-container"></div>
                              </a>
                              <form action="{{ route('ciudad.destroy', $item->id) }}" method="post">
                                  @csrf
                                  @method('delete')

                                  <a rel="tooltip" class="btn btn-success btn-link" href="{{ route('ciudad.edit', $item->id) }}" data-original-title="" title="">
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
                  {{-- {{ $ciudads->links() }} --}}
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

    $('#ciudad').DataTable({
        paging: true,
        responsive: true ,
        autoWidth: false
    });

  </script>
@stop

