@extends('adminlte::page')

@section('title', 'Quejas y Sugerencias')

@section('content_header')
    <h1>Buzón de Atención al Cliente</h1>
@stop

@section('content')
    <div class="card card-danger">
        <div class="card-header"><h3 class="card-title">Dejar una Reseña o Queja</h3></div>
        <div class="card-body">
            <form>
                <div class="form-group">
                    <label>Nombre del Cliente</label>
                    <input type="text" class="form-control" placeholder="Ingrese su nombre">
                </div>
                <div class="form-group">
                    <label>Su mensaje</label>
                    <textarea class="form-control" rows="4" placeholder="Describa su experiencia o queja con el taller..."></textarea>
                </div>
                <button type="button" class="btn btn-danger"><i class="fas fa-paper-plane"></i> Enviar Reseña</button>
            </form>
        </div>
    </div>
@stop