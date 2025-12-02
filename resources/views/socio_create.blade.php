<!-- socio_create.blade.php -->

@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Crear Socio</div>

                    <div class="card-body">
                        <form action="{{ route('socios.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="ciSocio">Cédula de Identidad</label>
                                <input type="text" name="ciSocio" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="apellidoPaterno">Apellido Paterno</label>
                                <input type="text" name="apellidoPaterno" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="apellidoMaterno">Apellido Materno</label>
                                <input type="text" name="apellidoMaterno" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="numeroMedidor">Número de Medidor</label>
                                <input type="text" name="numeroMedidor" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="direccion">Dirección</label>
                                <input type="text" name="direccion" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="telefono">Teléfono</label>
                                <input type="text" name="telefono" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="fechaIngreso">Fecha de Ingreso</label>
                                <input type="date" name="fechaIngreso" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="garantias">Garantías</label>
                                <input type="text" name="garantias" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="estado">Estado</label>
                                <input type="text" name="estado" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="categoria">Categoría</label>
                                <input type="text" name="categoria" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="Usuario_idUsuario">ID de Usuario</label>
                                <input type="text" name="Usuario_idUsuario" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="montoAccion">Monto de Acción</label>
                                <input type="text" name="montoAccion" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
