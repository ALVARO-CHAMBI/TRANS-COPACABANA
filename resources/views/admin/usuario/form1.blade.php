<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Nombre') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('nombre') ? ' has-danger' : '' }}">
        <input class="form-control{{ $errors->has('nombre') ? ' is-invalid' : '' }}" name="nombre" id="input-nombre" type="text" placeholder="{{ __('Nombre') }}" value="{{ old('nombre', isset($user->nombre) ? $user->nombre : '') }}" required="true" aria-required="true"/>
        @if ($errors->has('nombre'))
        <span id="nombre-error" class="error text-danger" for="input-nombre">{{ $errors->first('nombre') }}</span>
        @endif
    </div>
    </div>
</div>

<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Email') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('email') ? ' has-danger' : '' }}">
        <input class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" id="input-email" type="text" placeholder="{{ __('email') }}" value="{{ old('email', isset($user->email) ? $user->email : '') }}" required="true" aria-required="true"/>
        @if ($errors->has('email'))
        <span id="email-error" class="error text-danger" for="input-email">{{ $errors->first('email') }}</span>
        @endif
    </div>
    </div>
</div>
{{-- contraseña extraida en el modo encriptado
    <div class="row">
    <label class="col-sm-2 col-form-label">{{ __('password') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
        <input class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" id="input-password" type="text" placeholder="{{ __('password') }}" value="{{ old('password', isset($user->password) ? $user->password : '') }}" required="true" aria-required="true"/>
        @if ($errors->has('password'))
        <span id="password-error" class="error text-danger" for="input-password">{{ $errors->first('password') }}</span>
        @endif
    </div>
    </div>
</div>--}}

{{--
    //no es posible invertir el codigo hash generado al momento de registrar usuarios y no seria reocomendable tener acceso a  las contraseñas por politicas de privaciondad de usuarios 
    <div class="row">
    <label for="password" class="col-sm-2 col-form-label">{{ __('Contraseña') }}</label>

    <div class="col-sm-7">
        <div class="form-group{{ $errors->has('nombre') ? ' has-danger' : '' }}">
        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" value="{{ old('password', isset($user->password) ? $user->password : '') }}"  required autocomplete="new-password">

        @error('password')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        </div>
    </div>
</div>--}}



<div class="row">
    <label for="rol" class="col-sm-2 col-form-label">{{ __('Rol') }}</label>

    <div class="col-sm-7">
        <div class="form-group{{ $errors->has('rol') ? ' has-danger' : '' }}">
        {{-- <input id="rol" value="usuario" type="text" class="form-control @error('name') is-invalid @enderror" name="rol" value="{{ old('rol') }}" required autocomplete="name" autofocus> --}}
        <select id='rol' name ="rol" class="form-control">
            <option selected disabled readonly value="{{ old('nombre', isset($user->rol) ? $user->rol : '') }}">{{$user->rol}}</option>
            @foreach(['root','administrador','usuario'] as $rol)
            <option value="{{$rol}}">{{$rol }}</option>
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

<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Ciudad') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('ciudad_id') ? ' has-danger' : '' }}">
        <input class="form-control{{ $errors->has('ciudad_id') ? ' is-invalid' : '' }}" name="ciudad_id" id="input-ciudad_id" type="text" placeholder="{{ __('ciudad_id') }}" value="{{ old('ciudad_id', isset($user->ciudad_id) ? $user->ciudad_id : '') }}" required="true" aria-required="true"/>
        @if ($errors->has('ciudad'))
        <span id="nombre-error" class="error text-danger" for="input-ciudad">{{ $errors->first('ciudad_id') }}</span>
        @endif
    </div>
    </div>
</div>

{{--
<select-component paises="{{ $pais }}" ciudad="{{ isset($user->ciudad_id) ? $user->ciudad_id : '' }}"></select-component>
 <div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Pais') }}</label>
    <div class="col-sm-7">

    <div class="form-group">
        <div class="row">

            <div class="col-sm-7">

            <div class="form-group row">


                <select  v-model = "selected_pais" v-on:change="cargarCiudades" id='pais' name ="pai_id" class="form-control">
                    @foreach($pais as $pais)
                    <option value="{{$pais->id}}">{{$pais->nombre }}</option>
                    @endforeach
                </select>

            </div>
            </div>
        </div>
    </div>
    </div>
</div> --}}




