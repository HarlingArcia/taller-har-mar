@extends('adminlte::page')

@section('title', 'Facturación | Taller Har-Mar')

@section('content_header')
    <h1><i class="fas fa-file-invoice-dollar text-success"></i> Módulo de Facturación y Cobros</h1>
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

    <div class="row">
        <div class="col-md-5">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Políticas de Pago</h3></div>
                <div class="card-body">
                    <h5><i class="fas fa-money-bill-wave"></i> Métodos Aceptados</h5>
                    <ul>
                        <li>Efectivo (Córdobas y Dólares)</li>
                        <li>Transferencia Bancaria</li>
                        <li>Tarjetas de Crédito / Débito</li>
                    </ul>
                    <hr>
                    <h5><i class="fas fa-file-alt"></i> Requisitos para Factura Formal</h5>
                    <p class="text-muted">Para emitir una factura membretada, el cliente debe proporcionar su Número RUC o Cédula de Identidad al momento de finalizar el servicio.</p>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card card-success card-outline">
                <div class="card-header"><h3 class="card-title">Generar Nueva Factura</h3></div>
                <div class="card-body">
                    <form action="{{ url('/facturacion/guardar') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Seleccione el Servicio a Cobrar (Citas Atendidas)</label>
                            <select name="cita_id" class="form-control" required>
                                <option value="">Seleccione una cita pendiente de cobro...</option>
                                @foreach($citasPendientesCobro as $cita)
                                    <option value="{{ $cita->id }}">
                                        Fecha: {{ $cita->fecha_cita }} | Cliente: {{ $cita->vehiculo->cliente->nombre }} {{ $cita->vehiculo->cliente->apellido }} | Placa: {{ $cita->vehiculo->placa }}
                                    </option>
                                @endforeach
                            </select>
                            @if($citasPendientesCobro->isEmpty())
                                <small class="text-danger">No hay citas completadas pendientes de cobro.</small>
                            @endif
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Monto Total (C$)</label>
                                <input type="number" step="0.01" name="monto" class="form-control" placeholder="Ej: 1500.00" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Método de Pago</label>
                                <select name="metodo_pago" class="form-control" required>
                                    <option value="Efectivo">Efectivo</option>
                                    <option value="Transferencia">Transferencia</option>
                                    <option value="Tarjeta">Tarjeta de Crédito/Débito</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success btn-block" {{ $citasPendientesCobro->isEmpty() ? 'disabled' : '' }}>
                            <i class="fas fa-cash-register"></i> Registrar Pago y Generar Factura
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-dark mt-3">
        <div class="card-header"><h3 class="card-title">Historial de Ingresos</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped text-center">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>N° Factura</th>
                        <th>Fecha de Pago</th>
                        <th>Cliente</th>
                        <th>Vehículo</th>
                        <th>Método</th>
                        <th>Monto Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($facturas as $factura)
                    <tr>
                        <td><strong>#FAC-00{{ $factura->id }}</strong></td>
                        <td>{{ $factura->created_at->format('d/m/Y h:i A') }}</td>
                        <td>{{ $factura->cita->vehiculo->cliente->nombre }} {{ $factura->cita->vehiculo->cliente->apellido }}</td>
                        <td><span class="badge badge-info">{{ $factura->cita->vehiculo->placa }}</span></td>
                        <td>{{ $factura->metodo_pago }}</td>
                        <td class="text-success font-weight-bold">C$ {{ number_format($factura->monto, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-muted p-4">Aún no se han registrado pagos en el sistema.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop