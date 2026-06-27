@extends('adminlte::page')

@section('title', 'Clientes | Taller Har-Mar')

@section('content_header')
    <h1>Gestión de Clientes</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title mt-1">Lista de Clientes Registrados</h3>
            <div class="card-tools">
                <a href="{{ url('/clientes/crear') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Agregar Nuevo Cliente
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Cédula</th>
                            <th>Teléfono</th>
                            <th>Vehículo (Placa)</th>
                            <th>Lugar</th>
                            <th>Sexo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clientes as $cliente)
                        <tr>
                            <td>{{ $cliente->id }}</td>
                            <td>{{ $cliente->nombre }} {{ $cliente->apellido }}</td>
                            <td>{{ $cliente->cedula }}</td>
                            <td>{{ $cliente->telefono }}</td>
                            <td>
                                @foreach($cliente->vehiculos as $vehiculo)
                                    <span class="badge badge-info">{{ $vehiculo->placa }}</span> {{ $vehiculo->marca }}<br>
                                @endforeach
                            </td>
                            <td>{{ $cliente->lugar }}</td>
                            <td>{{ $cliente->sexo }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($clientes->isEmpty())
                <div class="text-center p-4">
                    <p class="text-muted">Aún no hay clientes registrados en el sistema.</p>
                </div>
            @endif
        </div>
    </div>
@stop