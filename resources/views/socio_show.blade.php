<!-- resources/views/socios/show.blade.php -->

<h1>Detalles del Socio</h1>

<p>CI: {{ $socio->ciSocio }}</p>
<p>Nombre: {{ $socio->nombre }}</p>
<p>Apellido Paterno: {{ $socio->apellidoPaterno }}</p>
<p>Apellido Materno: {{ $socio->apellidoMaterno }}</p>
<p>Número de Medidor: {{ $socio->numeroMedidor }}</p>
<p>Dirección: {{ $socio->direccion }}</p>
<p>Teléfono: {{ $socio->telefono }}</p>
<p>Fecha de Ingreso: {{ $socio->fechaIngreso }}</p>
<p>Garantías: {{ $socio->garantias }}</p>
<p>Estado: {{ $socio->estado }}</p>
<p>Categoría: {{ $socio->categoria }}</p>
<p>ID Usuario: {{ $socio->Usuario_idUsuario }}</p>
<p>Monto de Acción: {{ $socio->montoAccion }}</p>

