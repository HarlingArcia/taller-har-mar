@extends('adminlte::page')

@section('title', 'Agregar Cliente | Taller Har-Mar')

@section('content_header')
    <h1><i class="fas fa-user-plus text-primary"></i> Registrar Nuevo Ingreso</h1>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <h5><i class="icon fas fa-ban"></i> ¡Atención!</h5>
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
                    <div class="col-md-4 form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Juan" required value="{{ old('nombre') }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Apellido</label>
                        <input type="text" name="apellido" class="form-control" placeholder="Ej: Pérez" required value="{{ old('apellido') }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Cédula</label>
                        <input type="text" name="cedula" class="form-control" placeholder="000-000000-0000A" required value="{{ old('cedula') }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" class="form-control" placeholder="Tigo o Claro" required value="{{ old('telefono') }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Correo (Opcional)</label>
                        <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com" value="{{ old('email') }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Lugar / Dirección</label>
                        <input type="text" name="lugar" class="form-control" placeholder="Barrio o Ciudad" required value="{{ old('lugar') }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Sexo</label>
                        <select name="sexo" class="form-control" required>
                            <option value="">Seleccione...</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-success">
            <div class="card-header"><h3 class="card-title">2. Datos del Vehículo</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Placa</label>
                        <input type="text" name="placa" class="form-control" placeholder="Ej: M 123456" required value="{{ old('placa') }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Marca y Modelo</label>
                        <input type="text" name="marca" class="form-control" placeholder="Ej: Toyota Hilux" required value="{{ old('marca') }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Tipo de Vehículo</label>
                        <select name="tipo" class="form-control" required>
                            <option value="">Seleccione...</option>
                            <option value="Sedán">Sedán</option>
                            <option value="Camioneta">Camioneta</option>
                            <option value="Motocicleta">Motocicleta</option>
                            <option value="Camión">Camión</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-warning">
            <div class="card-header"><h3 class="card-title">3. Detalles de la Cita</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label>Día de la Cita</label>
                        <input type="date" name="fecha_cita" class="form-control" required value="{{ old('fecha_cita') }}">
                    </div>
                    
                    <div class="col-md-3 form-group">
                        <label>Mecánico Asignado</label>
                        <select name="mecanico" class="form-control" required>
                            <option value="">Seleccione al mecánico...</option>
                            <option value="Roberto Sánchez">Roberto Sánchez (Motor)</option>
                            <option value="Luis Pérez">Luis Pérez (Frenos)</option>
                            <option value="Mario Gómez">Mario Gómez (Eléctrico)</option>
                            <option value="Ana Torres">Ana Torres (General)</option>
                        </select>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Descripción de la Falla</label>
                        <textarea name="descripcion_falla" class="form-control" rows="1" placeholder="Ej: Ruido en el motor al acelerar" required>{{ old('descripcion_falla') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-5 text-right">
            <a href="{{ url('/clientes') }}" class="btn btn-secondary mr-2">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Todo el Registro</button>
        </div>
    </form>
@stop