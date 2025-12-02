@extends('adminlte::page')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">Usuario {{ $user->id }}</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>ID</th><td>{{ $user->id }}</td>
                                    </tr>
                                    <tr>
                                        <th> Nombre </th><td> {{ $user->nombre }} </td>
                                    </tr>
                                    <tr>
                                        <th> Email </th><td> {{ $user->email }} </td>
                                    </tr>
                                    <tr>
                                        <th> Rol </th><td> {{ $user->rol }} </td>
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
