@extends('adminlte::page')

@section('content')
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <form method="post" action="{{ route('roles.store') }}" autocomplete="off" class="form-horizontal">
            @csrf
            @method('post')

            <div class="card ">
              <div class="card-header card-header-primary">
                <h4 class="card-title">{{ __('Agregar Rol') }}</h4>
                <p class="card-category"></p>
              </div>
              <div class="card-body ">
                <div class="row">
                  <div class="col-md-12 text-right">
                      <a href="{{ route('usuario.index') }}" class="btn btn-sm btn-primary">{{ __('Volver a la lista') }}</a>
                  </div>
                </div>
                    <div class="row">
                        <label for="name" class="col-sm-2 col-form-label">{{ __('Nombre') }}</label>
                        <div class="col-sm-7">
                            <div class="form-group{{ $errors->has('nombre') ? ' has-danger' : '' }}">
                                <input id="nombre" type="text" class="form-control @error('nombre') is-invalid @enderror" name="nombre"  required autocomplete="administrador" autofocus>
                                @error('nombre')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive mb-3">
                        <label for="permissions" class="form-label">Permisos:</label>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Permiso</th>
                                    <th>Seleccionar</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($permisions as $permission)
                                <tr>
                                    <td>{{ $permission->name }}</td>
                                    <td>
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}">
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
              </div>
              <div class="card-footer ml-auto mr-auto">
                <button type="submit" class="btn btn-primary">{{ __('Agregar Rol') }}</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@stop

@section('js')
<script src="{{ asset('js/app.js') }}" defer></script>

@stop
