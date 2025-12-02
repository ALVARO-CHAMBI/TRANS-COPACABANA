@extends('adminlte::page')

@section('content')
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <form method="post" action="{{ route('usuario.store') }}" autocomplete="off" class="form-horizontal">
            @csrf
            @method('post')

            <div class="card ">
              <div class="card-header card-header-primary">
                <h4 class="card-title">{{ __('Agregar Usuario') }}</h4>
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
                                <input id="nombre" type="text" class="form-control @error('nombre') is-invalid @enderror" name="nombre" value="{{ old('nombre', isset($user->nombre) ? $user->nombre : '') }}" required autocomplete="nombre" autofocus>
                                @error('nombre')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            </div>
                    </div>

                        <div class="row">
                            <label for="email" class="col-sm-2 col-form-label">{{ __('E-Mail') }}</label>

                            <div class="col-sm-7">
                                <div class="form-group{{ $errors->has('email') ? ' has-danger' : '' }}">
                                <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', isset($user->email) ? $user->email : '') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="password" class="col-sm-2 col-form-label">{{ __('Contraseña') }}</label>

                            <div class="col-sm-7">
                                <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" value="" autocomplete="new-password">
                             @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="password-confirm" class="col-sm-2 col-form-label">{{ __('Confirmar Contraseña') }}</label>

                            <div class="col-sm-7">
                                <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" value="" autocomplete="new-password">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="rol" class="col-sm-2 col-form-label">{{ __('Rol') }}</label>

                            <div class="col-sm-7">
                                <div class="form-group{{ $errors->has('rol') ? ' has-danger' : '' }}">
                                    {{-- <input id="rol" value="usuario" type="text" class="form-control @error('name') is-invalid @enderror" name="rol" value="{{ old('rol') }}" required autocomplete="name" autofocus> --}}
                                    <select id='rol_id' name ="rol_id" class="form-control">
                                        <option selected disabled readonly>Seleccionar Rol</option>
                                        @foreach($rols as $rol)
                                        <option value="{{$rol->id}}">{{$rol->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('rol')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

              </div>
              <div class="card-footer ml-auto mr-auto">
                <button type="submit" class="btn btn-primary">{{ __('Agregar Usuario') }}</button>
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
