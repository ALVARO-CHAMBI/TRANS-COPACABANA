@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Crear Socio</h1>

        <form action="{{ route('socios.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="ciSocio">Cédula de Identidad</label>
        <input type="text" name="ciSocio" id="ciSocio" class="form-control">
    </div>

    <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" class="form-control">
    </div>

    <div class="form-group">
        <label for="apellidoPaterno">Apellido Paterno</label>
        <input type="text" name="apellidoPaterno" id="apellidoPaterno" class="form-control">
    </div>

    <div class="form-group">
        <label for="apellidoMaterno">Apellido Materno</label>
        <input type="text" name="apellidoMaterno" id="apellidoMaterno" class="form-control">
    </div>

    <div class="form-group">
        <label for="numeroMedidor">Número de Medidor</label>
        <input type="text" name="numeroMedidor" id="numeroMedidor" class="form-control">
    </div>

    <div class="form-group">
        <label for="direccion">Dirección</label>
        <input type="text" name="direccion" id="direccion" class="form-control">
    </div>

    <div class="form-group">
        <label for="telefono">Teléfono</label>
        <input type="text" name="telefono" id="telefono" class="form-control">
    </div>

    <div class="form-group">
        <label for="fechaIngreso">Fecha de Ingreso</label>
        <input type="date" name="fechaIngreso" id="fechaIngreso" class="form-control">
    </div>

    <div class="form-group">
        <label for="garantias">Garantías</label>
        <input type="text" name="garantias" id="garantias" class="form-control">
    </div>

    <div class="form-group">
        <label for="estado">Estado</label>
        <input type="text" name="estado" id="estado" class="form-control">
    </div>

    <div class="form-group">
        <label for="categoria">Categoría</label>
        <input type="text" name="categoria" id="categoria" class="form-control">
    </div>

    <div class="form-group">
        <label for="Usuario_idUsuario">ID de Usuario</label>
        <input type="text" name="Usuario_idUsuario" id="Usuario_idUsuario" class="form-control">
    </div>

    <div class="form-group">
        <label for="montoAccion">Monto de Acción</label>
        <input type="text" name="montoAccion" id="montoAccion" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
    </div>
@endsection
