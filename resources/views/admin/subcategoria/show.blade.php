@extends('adminlte::page')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">Subcategoria {{ $subcategoria->id }}</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>ID</th><td>{{ $subcategoria->id }}</td>
                                    </tr>
                                    <tr>
                                        <th> Nombre </th><td> {{ $subcategoria->nombre }} </td>
                                    </tr>
                                    <tr>
                                        <th> Categoria </th><td> {{ $subcategoria->categoria->nombre }} </td>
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
