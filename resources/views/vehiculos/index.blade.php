@extends('adminlte::page')

@section('title', 'Vehículos | Taller Har-Mar')

@section('content_header')
    <h1>Gestión de Vehículos</h1>
@stop

@section('content')
    <div class="card card-success card-outline">
        <div class="card-header">
            <h3 class="card-title">Vehículos en el Sistema</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>ID</th>
                        <th>Placa</th>
                        <th>Marca</th>
                        <th>Tipo</th>
                        <th>Dueño del Vehículo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vehiculos as $vehiculo)
                    <tr>
                        <td>{{ $vehiculo->id }}</td>
                        <td>{{ $vehiculo->placa }}</td>
                        <td>{{ $vehiculo->marca }}</td>
                        <td>{{ $vehiculo->tipo }}</td>
                        <td>
                            @if($vehiculo->cliente)
                                {{ $vehiculo->cliente->nombre }} {{ $vehiculo->cliente->apellido }}
                            @else
                                <span class="text-danger">Sin dueño asignado</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop