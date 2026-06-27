@extends('adminlte::page')

@section('title', 'Citas | Taller Har-Mar')

@section('content_header')
    <h1>Control de Citas</h1>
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
        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-clock"></i> Citas Pendientes</h3></div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($pendientes as $cita)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1"><i class="fas fa-calendar-day text-primary"></i> {{ $cita->fecha_cita }}</h5>
                                    <p class="mb-1 text-white">{{ $cita->descripcion_falla }}</p>
                                    
                                    <p class="mb-0 text-info"><i class="fas fa-wrench"></i> Mecánico: {{ $cita->mecanico ?? 'No asignado' }}</p>
                                </div>
                                
                                <form action="{{ url('/citas/'.$cita->id.'/atender') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('¿Seguro que deseas marcar a este cliente como atendido?')">
                                        <i class="fas fa-check"></i> Atendido
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted p-4">No hay citas pendientes por el momento.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-success">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-check-double"></i> Citas Atendidas</h3></div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($atendidas as $cita)
                            <li class="list-group-item">
                                <h5 class="mb-1 text-success"><i class="fas fa-calendar-check"></i> {{ $cita->fecha_cita }}</h5>
                                <p class="mb-1 text-white">{{ $cita->descripcion_falla }}</p>
                                
                                <p class="mb-0 text-info"><i class="fas fa-wrench"></i> Mecánico: {{ $cita->mecanico ?? 'No asignado' }}</p>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted p-4">Aún no se han registrado citas atendidas.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop