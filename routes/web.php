<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\FacturacionController;
use App\Http\Controllers\QuejaController;
use App\Models\Cliente;
use App\Models\Vehiculo;
use App\Models\Cita;
use App\Models\Queja;

// Ruta del Resumen (Dashboard)
Route::get('/', function () {
    $totalClientes = Cliente::count();
    $totalVehiculos = Vehiculo::count();
    $citasPendientes = Cita::where('estado', 'Pendiente')->count();
    
    // Traemos las últimas 6 quejas/reseñas
    $reseñas = Queja::latest()->take(6)->get(); 
    
    return view('inicio', compact('totalClientes', 'totalVehiculos', 'citasPendientes', 'reseñas'));
});

// Rutas de Clientes
Route::get('/clientes', [ClienteController::class, 'index']);
Route::get('/clientes/crear', [ClienteController::class, 'create']);
Route::post('/clientes/guardar', [ClienteController::class, 'store']);

// Rutas de los demás módulos
Route::get('/vehiculos', [VehiculoController::class, 'index']);
Route::get('/citas', [CitaController::class, 'index']);
Route::post('/citas/{id}/atender', [CitaController::class, 'marcarAtendido']);
Route::get('/facturacion', [FacturacionController::class, 'index']);
Route::post('/facturacion/guardar', [FacturacionController::class, 'store']); // <-- AGREGA ESTA LÍNEA
Route::get('/mecanicos', [App\Http\Controllers\MecanicoController::class, 'index']);

// Rutas de Quejas
Route::get('/quejas', [QuejaController::class, 'index']);
Route::post('/quejas/guardar', [QuejaController::class, 'store']);

