@extends('adminlte::page')

@section('title', 'Registrar Ingreso')

@section('content_header')
    <h1>Nuevo Registro de Ingreso (Taller)</h1>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/clientes/guardar') }}" method="POST">
        @csrf
        
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">1. Datos del Cliente</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 class=form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" required value="{{ old('nombre') }}">
                    </div>
                    <div class="col-md-4 class=form-group">
                        <label>Apellido</label>
                        <input type="text" name="apellido" class="form-control" required value="{{ old('apellido') }}">
                    </div>
                    <div class="col-md-4 class=form-group">
                        <label>Cédula</label>
                        <input type="text" name="cedula" class="form-control" required value="{{ old('cedula') }}">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4 class=form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" class="form-control" required value="{{ old('telefono') }}">
                    </div>
                    <div class="col-md-4 class=form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                    <div class="col-md-2 class=form-group">
                        <label>Lugar / Dirección</label>
                        <input type="text" name="lugar" class="form-control" required value="{{ old('lugar') }}">
                    </div>
                    <div class="col-md-2 class=form-group">
                        <label>Sexo</label>
                        <select name="sexo" class="form-control" required>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-info">
            <div class="card-header"><h3 class="card-title">2. Datos del Vehículo</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 class=form-group">
                        <label>Placa del Vehículo</label>
                        <input type="text" name="placa" class="form-control" required value="{{ old('placa') }}">
                    </div>
                    <div class="col-md-4 class=form-group">
                        <label>Marca</label>
                        <input type="text" name="marca" class="form-control" required value="{{ old('marca') }}">
                    </div>
                    <div class="col-md-4 class=form-group">
                        <label>Tipo de Vehículo</label>
                        <input type="text" name="tipo" class="form-control" placeholder="Ej: Sedán, Moto" required value="{{ old('tipo') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-success">
            <div class="card-header"><h3 class="card-title">3. Detalles de la Cita</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 class=form-group">
                        <label>Día de la Cita</label>
                        <input type="date" name="fecha_cita" class="form-control" required value="{{ old('fecha_cita') }}">
                    </div>
                    <div class="col-md-8 class=form-group">
                        <label>Descripción de la Falla</label>
                        <textarea name="descripcion_falla" class="form-control" rows="2" required>{{ old('descripcion_falla') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-save"></i> Guardar Todo el Registro</button>
            <a href="{{ url('/clientes') }}" class="btn btn-secondary btn-lg">Cancelar</a>
        </div>
    </form>
@stop