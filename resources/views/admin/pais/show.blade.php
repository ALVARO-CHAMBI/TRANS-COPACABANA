@extends('adminlte::page')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">Pais {{ $pai->id }}</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>ID</th><td>{{ $pai->id }}</td>
                                    </tr>
                                    <tr>
                                        <th> Nombre </th><td> {{ $pai->nombre }} </td>
                                    </tr>
                                    <tr>
                                        <th> Descripcion </th><td> {{ $pai->descripcion }} </td>
                                    </tr>
                                    <tr>
                                        <th>Imagen</th><td> <img class="img-fluid" src="{{ asset($pai->imagen)}}" alt="Responsive image"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
