<form action="{{ route('lecturas.destroy', $lectura->id) }}" method="POST">
    @csrf
    @method('DELETE')
    
    <p>¿Estás seguro de que deseas eliminar esta lectura de medidor?</p>
    
    <button type="submit" class="btn btn-danger">Eliminar</button>
</form>