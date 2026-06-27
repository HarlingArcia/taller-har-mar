@extends('adminlte::page')

@section('title', 'Quejas y Sugerencias')

@section('content_header')
    <h1>Buzón de Atención al Cliente</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card card-danger">
        <div class="card-header"><h3 class="card-title">Dejar una Reseña o Queja</h3></div>
        <div class="card-body">
            <form action="{{ url('/quejas/guardar') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nombre del Cliente</label>
                    <input type="text" name="nombre_cliente" class="form-control" placeholder="Ingrese su nombre" required>
                </div>
                <div class="form-group">
                    <label>Su mensaje</label>
                    <textarea name="mensaje" class="form-control" rows="4" placeholder="Describa su experiencia o queja con el taller..." required></textarea>
                </div>
                <button type="submit" class="btn btn-danger"><i class="fas fa-paper-plane"></i> Enviar Reseña</button>
            </form>
        </div>
    </div>
@stop