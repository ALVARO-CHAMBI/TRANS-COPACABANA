@extends('adminlte::page')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">socio {{ $socio->idSocio }}</div>
                    <div class="row">
                  <div class="col-md-12 text-right">
                      <a href="{{ route('socios.index') }}" class="btn btn-sm btn-primary">{{ __('Volver a la lista') }}</a>
                  </div>
                </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    
                                    
                                    <tr>
                                        <th>C.I</th><td>{{ $socio->ciSocio }}</td>
                                    </tr>
                                    <tr>
                                        <th> Nombre </th><td> {{ $socio->nombres }} </td>
                                    </tr>
                                    <tr>
                                        <th> apellido Paterno </th><td> {{ $socio->apellidoPaterno }} </td>
                                    </tr>
                                    <tr>
                                        <th> apellido Materno </th><td> {{ $socio->apellidoMaterno }} </td>
                                    </tr>
                                    <tr>
                                        <th> numero Medidor </th><td> {{ $socio->numeroMedidor }} </td>
                                    </tr>
                                    <tr>
                                        <th> Direccion </th><td> {{ $socio->direccion }} </td>
                                    </tr>
                                    <tr>
                                        <th> Categoria </th><td> {{ $socio->categoria }} </td>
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
