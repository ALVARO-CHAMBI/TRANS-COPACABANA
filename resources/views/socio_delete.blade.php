@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Eliminar Socio</h1>

        <p>¿Estás seguro de que deseas eliminar al socio {{ $socio->nombre }}?</p>

        <form action="{{ route('socio.destroy', $socio->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">Eliminar</button>
        </form>
    </div>
@endsection
