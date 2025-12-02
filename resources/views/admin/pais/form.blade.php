<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Nombre') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('nombre') ? ' has-danger' : '' }}">
        <input class="form-control{{ $errors->has('nombre') ? ' is-invalid' : '' }}" name="nombre" id="input-nombre" type="text" placeholder="{{ __('Nombre') }}" value="{{ old('nombre', isset($pai->nombre) ? $pai->nombre : '') }}" required="true" aria-required="true"/>
        @if ($errors->has('nombre'))
        <span id="nombre-error" class="error text-danger" for="input-nombre">{{ $errors->first('nombre') }}</span>
        @endif
    </div>
    </div>
</div>
@isset($pai->imagen)
    <img src="{{ asset($pai->imagen) }}" alt=""  width="100px">
@endisset


<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Imagen') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('imagen') ? ' has-danger' : '' }}">
        <input type="file" name="imagen" id="" accept="image/*"/>
        @if ($errors->has('file'))
        <span id="nombre-error" class="error text-danger" for="input-nombre">{{ $errors->first('nombre') }}</span>
        @endif
    </div>
    </div>
</div>

<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Descripción') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('descripcion') ? ' has-danger' : '' }}">
        <textarea class="form-control{{ $errors->has('descripcion') ? ' is-invalid' : '' }}" name="descripcion" id="input-descripcion" type="text" placeholder="{{ __('Descripción') }}" required="true" aria-required="true">{{ old('descripcion', isset($pai->descripcion) ? $pai->descripcion : '') }}</textarea>
        @if ($errors->has('descripcion'))
        <span id="descripcion-error" class="error text-danger" for="input-descripcion">{{ $errors->first('descripcion') }}</span>
        @endif
    </div>
    </div>
</div>
