@extends('adminlte::page')

@section('title', 'Resumen | Taller Har-Mar')

@section('content_header')
    <h1>Panel de Control Principal</h1>
@stop

@section('content')
    <div class="card bg-gradient-dark">
        <div class="card-body text-center p-4">
            <h2 class="mb-3"><i class="fas fa-tools text-warning"></i> ¡Bienvenido al Sistema de Taller Har-Mar!</h2>
            <p class="lead">"Donde la precisión técnica y la pasión por los motores se encuentran."</p>
            <hr class="bg-secondary" style="border-top: 1px solid rgba(255,255,255,0.2);">
            <p class="font-italic" style="font-size: 1.1rem;">
                "Un vehículo no es solo un conjunto de piezas, es el compañero de viaje de nuestros clientes. 
                Nuestro deber como profesionales no es solo reparar máquinas, sino garantizar la seguridad, 
                la confianza y la tranquilidad de cada familia en cada kilómetro recorrido."
            </p>
        </div>
    </div>

    <h4 class="mt-4 mb-3 text-secondary">Resumen Operativo</h4>
    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalClientes }}</h3>
                    <p>Clientes Registrados</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
                <a href="{{ url('/clientes') }}" class="small-box-footer">Ver clientes <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        
        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalVehiculos }}</h3>
                    <p>Vehículos en Sistema</p>
                </div>
                <div class="icon"><i class="fas fa-car"></i></div>
                <a href="{{ url('/vehiculos') }}" class="small-box-footer">Ver vehículos <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $citasPendientes }}</h3>
                    <p>Citas Pendientes</p>
                </div>
                <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                <a href="{{ url('/citas') }}" class="small-box-footer">Ver citas <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <h4 class="mt-4 mb-3 text-secondary">Últimos Comentarios de Clientes</h4>
    <div class="row">
        @forelse($reseñas as $reseña)
            <div class="col-md-4">
                <div class="card card-outline card-danger">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-comment-dots text-danger"></i> {{ $reseña->nombre_cliente }}
                        </h3>
                    </div>
                    <div class="card-body text-muted">
                        "{{ $reseña->mensaje }}"
                    </div>
                    <div class="card-footer text-right text-sm text-muted py-1">
                        Hace {{ $reseña->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-default-secondary">
                    <i class="fas fa-info-circle"></i> Aún no hay reseñas o quejas registradas en el sistema.
                </div>
            </div>
        @endforelse
    </div>
@stop