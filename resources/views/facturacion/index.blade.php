@extends('adminlte::page')

@section('title', 'Facturación')

@section('content_header')
    <h1>Políticas de Pago y Facturación</h1>
@stop

@section('content')
    <div class="card card-info">
        <div class="card-body">
            <h4><i class="fas fa-money-bill-wave"></i> Métodos Aceptados</h4>
            <ul>
                <li>Efectivo (Córdobas y Dólares)</li>
                <li>Transferencia Bancaria</li>
                <li>Tarjetas de Crédito / Débito</li>
            </ul>
            <hr>
            <h4><i class="fas fa-file-invoice"></i> Requisitos para Factura Formal</h4>
            <p>Para emitir una factura membretada, el cliente debe proporcionar su Número RUC o Cédula de Identidad al momento de finalizar el servicio.</p>
        </div>
    </div>
@stop