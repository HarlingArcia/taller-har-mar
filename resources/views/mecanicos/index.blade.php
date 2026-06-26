@extends('adminlte::page')

@section('title', 'Mecánicos')

@section('content_header')
    <h1>Nuestro Equipo de Mecánicos</h1>
@stop

@section('content')
    <div class="row">
        @foreach($mecanicos as $mecanico)
        <div class="col-md-3">
            <div class="card card-primary card-outline">
                <div class="card-body box-profile">
                    <h3 class="profile-username text-center">{{ $mecanico['nombre'] }}</h3>
                    <p class="text-muted text-center">{{ $mecanico['especialidad'] }}</p>
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>Experiencia</b> <a class="float-right">{{ $mecanico['experiencia'] }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@stop