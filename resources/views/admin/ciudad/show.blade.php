@extends('adminlte::page')
 
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">Ciudad {{ $ciudad->id }}</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>ID</th><td>{{ $ciudad->id }}</td>
                                    </tr>
                                    <tr>
                                        <th> Nombre </th><td> {{ $ciudad->nombre }} </td>
                                    </tr>
                                    <tr>
                                        <th> Pais </th><td> {{ $ciudad->pai->nombre }} </td>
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