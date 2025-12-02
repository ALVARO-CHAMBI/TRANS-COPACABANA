<form action="{{ route('lecturas.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="lecturaActual">Lectura Actual</label>
        <input type="text" name="lecturaActual" id="lecturaActual" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="lecturaAnterior">Lectura Anterior</label>
        <input type="text" name="lecturaAnterior" id="lecturaAnterior" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="mes">Mes</label>
        <input type="text" name="mes" id="mes" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="fechaRegistro">Fecha de Registro</label>
        <input type="text" name="fechaRegistro" id="fechaRegistro" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="observacion">Observación</label>
        <textarea name="observacion" id="observacion" class="form-control"></textarea>
    </div>

    <div class="form-group">
        <label for="Socio_idSocio">ID Socio</label>
        <input type="text" name="Socio_idSocio" id="Socio_idSocio" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
