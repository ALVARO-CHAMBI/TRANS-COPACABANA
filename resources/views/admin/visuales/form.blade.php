

<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('ID Socio') }}</label>
    <div class="col-sm-7">
        <div class="form-group{{ $errors->has('idSocio') ? ' has-danger' : '' }}">
            <input class="form-control{{ $errors->has('idSocio') ? ' is-invalid' : '' }}" name="idSocio" id="input-idSocio" type="text" placeholder="{{ __('ID Socio') }}" value="{{ old('idSocio', isset($idSocio) ? $idSocio : '') }}" required="true" aria-required="true"/>
            @if ($errors->has('idSocio'))
                <span id="idSocio-error" class="error text-danger" for="input-idSocio">{{ $errors->first('idSocio') }}</span>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('C.I') }}</label>
    <div class="col-sm-7">
        <div class="form-group{{ $errors->has('ciSocio') ? ' has-danger' : '' }}">
            <input class="form-control{{ $errors->has('ciSocio') ? ' is-invalid' : '' }}" name="ciSocio" id="input-ciSocio" type="text" placeholder="{{ __('CI Socio') }}" value="{{ old('ciSocio', isset($socio->ciSocio) ? $socio->ciSocio : '') }}" required="true" aria-required="true"/>
            @if ($errors->has('ciSocio'))
                <span id="ciSocio-error" class="error text-danger" for="input-ciSocio">{{ $errors->first('ciSocio') }}</span>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Número de Medidor') }}</label>
    <div class="col-sm-7">
        <div class="form-group{{ $errors->has('numeroMedidor') ? ' has-danger' : '' }}">
            <input class="form-control{{ $errors->has('numeroMedidor') ? ' is-invalid' : '' }}" name="numeroMedidor" id="numeroMedidor" type="text" placeholder="{{ __('Número de Medidor') }}" value="{{ old('numeroMedidor', isset($socio->numeroMedidor) ? $socio->numeroMedidor : '') }}" required="true" aria-required="true"/>
            @if ($errors->has('numeroMedidor'))
                <span id="numeroMedidor-error" class="error text-danger" for="input-numeroMedidor">{{ $errors->first('numeroMedidor') }}</span>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Nombre') }}</label>
    <div class="col-sm-7">
        <div class="form-group{{ $errors->has('nombres') ? ' has-danger' : '' }}">
            <input class="form-control{{ $errors->has('nombres') ? ' is-invalid' : '' }}" name="nombres" id="nombres" type="text" placeholder="{{ __('Nombre') }}" value="{{ old('nombre', isset($socio->nombres) ? $socio->nombres : '') }}" required="true" aria-required="true"/>
            @if ($errors->has('nombres'))
                <span id="nombre-error" class="error text-danger" for="input-nombre">{{ $errors->first('nombres') }}</span>
            @endif
        </div>
    </div>
</div>
<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Apellido Paterno') }}</label>
    <div class="col-sm-7">
        <div class="form-group{{ $errors->has('apellidoPaterno') ? ' has-danger' : '' }}">
            <input class="form-control{{ $errors->has('apellidoPaterno') ? ' is-invalid' : '' }}" name="apellidoPaterno" id="input-apellidoPaterno" type="text" placeholder="{{ __('Apellido Paterno') }}" value="{{ old('apellidoPaterno', isset($socio->apellidoPaterno) ? $socio->apellidoPaterno : '') }}" required="true" aria-required="true"/>
            @if ($errors->has('apellidoPaterno'))
                <span id="apellidoPaterno-error" class="error text-danger" for="input-apellidoPaterno">{{ $errors->first('apellidoPaterno') }}</span>
            @endif
        </div>
    </div>
</div>
<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Apellido Materno') }}</label>
    <div class="col-sm-7">
        <div class="form-group{{ $errors->has('apellidoMaterno') ? ' has-danger' : '' }}">
            <input class="form-control{{ $errors->has('apellidoMaterno') ? ' is-invalid' : '' }}" name="apellidoMaterno" id="input-apellidoMaterno" type="text" placeholder="{{ __('Apellido Materno') }}" value="{{ old('apellidoMaterno', isset($socio->apellidoMaterno) ? $socio->apellidoMaterno : '') }}" required="true" aria-required="true"/>
            @if ($errors->has('apellidoMaterno'))
                <span id="apellidoMaterno-error" class="error text-danger" for="input-apellidoMaterno">{{ $errors->first('apellidoMaterno') }}</span>
            @endif
        </div>
    </div>
</div>
<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Direccion') }}</label>
    <div class="col-sm-7">
        <div class="form-group{{ $errors->has('Direccion') ? ' has-danger' : '' }}">
            <input class="form-control{{ $errors->has('Direccion') ? ' is-invalid' : '' }}" name="Direccion" id="input-Direccion" type="text" placeholder="{{ __('Direccion') }}" value="{{ old('Direccion', isset($socio->direccion) ? $socio->direccion : '') }}" />
            @if ($errors->has('Direccion'))
                <span id="Direccion-error" class="error text-danger" for="input-Direccion">{{ $errors->first('Direccion') }}</span>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Categoría') }}</label>
    <div class="col-sm-7">
        <div class="form-group{{ $errors->has('categoria') ? ' has-danger' : '' }}">
            <input class="form-control{{ $errors->has('categoria') ? ' is-invalid' : '' }}" name="categoria" id="input-categoria" type="text" placeholder="{{ __('Categoría') }}" value="{{ old('categoria', isset($socio->categoria) ? $socio->categoria : '') }}" required="true" aria-required="true"/>
            @if ($errors->has('categoria'))
                <span id="categoria-error" class="error text-danger" for="input-categoria">{{ $errors->first('categoria') }}</span>
            @endif
        </div>
    </div>
</div>
<!-- @isset($categoria->imagen)
    <img src="{{ asset($categoria->imagen) }}" alt=""  width="100px">
@endisset -->

<!-- <div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Imagen') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('imagen') ? ' has-danger' : '' }}">
        <input type="file" name="imagen" id="" accept="image/*"/>
        @if ($errors->has('file'))
        <span id="nombre-error" class="error text-danger" for="input-nombre">{{ $errors->first('nombre') }}</span>
        @endif
    </div>
    </div>
</div> -->

<!-- <div class="row"> -->
    <!-- <label class="col-sm-2 col-form-label">{{ __('Descripción') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('descripcion') ? ' has-danger' : '' }}">
        <textarea class="form-control{{ $errors->has('descripcion') ? ' is-invalid' : '' }}" name="descripcion" id="input-descripcion" type="text" placeholder="{{ __('Descripción') }}">{{ old('descripcion', isset($categoria->descripcion) ? $categoria->descripcion : '') }}</textarea>
        @if ($errors->has('descripcion'))
        <span id="descripcion-error" class="error text-danger" for="input-descripcion">{{ $errors->first('descripcion') }}</span>
        @endif
    </div>
    </div>
</div> -->
