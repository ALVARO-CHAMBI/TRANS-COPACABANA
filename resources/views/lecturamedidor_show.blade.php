<div class="container">
    <h1>Detalles de la Lectura de Medidor</h1>
    <hr>
    
    <div class="row">
        <div class="col-md-6">
            <h3>Información de la Lectura de Medidor</h3>
            <p><strong>ID:</strong> {{ $lectura->id }}</p>
            <p><strong>Lectura Actual:</strong> {{ $lectura->lecturaActual }}</p>
            <p><strong>Lectura Anterior:</strong> {{ $lectura->lecturaAnterior }}</p>
            <p><strong>Mes:</strong> {{ $lectura->mes }}</p>
            <p><strong>Fecha de Registro:</strong> {{ $lectura->fechaRegistro }}</p>
            <p><strong>Observación:</strong> {{ $lectura->observacion }}</p>
        </div>
        <div class="col-md-6">
            <h3>Información del Socio</h3>
            <p><strong>ID de Socio:</strong> {{ $lectura->Socio_idSocio }}</p>
            <!-- Agrega aquí los demás campos del socio que desees mostrar -->
        </div>
    </div>
    
    <a href="{{ route('lecturas.index') }}" class="btn btn-primary">Volver</a>
</div>
