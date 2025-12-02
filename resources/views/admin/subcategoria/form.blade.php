<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Nombre') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('nombre') ? ' has-danger' : '' }}">
        <input class="form-control{{ $errors->has('nombre') ? ' is-invalid' : '' }}" name="nombre" id="input-nombre" type="text" placeholder="{{ __('Nombre') }}" value="{{ old('nombre', isset($subcategoria->nombre) ? $subcategoria->nombre : '') }}" required="true" aria-required="true"/>
        @if ($errors->has('nombre'))
        <span id="nombre-error" class="error text-danger" for="input-nombre">{{ $errors->first('nombre') }}</span>
        @endif
    </div>
    </div>
</div>
<div class="row">
    <label class="col-sm-2 col-form-label">{{ __('Categoria') }}</label>
    <div class="col-sm-7">
    <div class="form-group{{ $errors->has('categoria_id') ? ' has-danger' : '' }}">
        <textarea class="form-control{{ $errors->has('categoria_id') ? ' is-invalid' : '' }}" name="categoria_id" id="input-categoria_id" type="text" placeholder="{{ __('Categoria') }}" required="true" aria-required="true">{{ old('categoria_id', isset($categoria->categoria_id) ? $categoria->categoria_id : '') }}</textarea>
        @if ($errors->has('categoria_id'))
        <span id="categoria_id-error" class="error text-danger" for="input-categoria_id">{{ $errors->first('categoria_id') }}</span>
        @endif
    </div>
    </div>
</div>