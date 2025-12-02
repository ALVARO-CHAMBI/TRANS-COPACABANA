@extends('adminlte::page')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">Categoria {{ $categoria->id }}</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>ID</th><td>{{ $categoria->id }}</td>
                                    </tr>
                                    <tr>
                                        <th> Nombre </th><td> {{ $categoria->nombre }} </td>
                                    </tr>
                                    <tr>
                                        <th> Descripcion </th><td> {{ $categoria->descripcion }} </td>
                                    </tr>
                                    <tr>
                                        <th> Imagen </th><td> <img class="img-fluid" src="{{ asset($categoria->imagen)}}" alt="Responsive image"> </td>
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
