<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\MecanicoController;
use App\Http\Controllers\FacturacionController;
use App\Http\Controllers\QuejaController;
use App\Models\Cliente;
use App\Models\Vehiculo;
use App\Models\Cita;

// Ruta del Resumen (Dashboard)
Route::get('/', function () {
    $totalClientes = Cliente::count();
    $totalVehiculos = Vehiculo::count();
    $citasPendientes = Cita::where('estado', 'Pendiente')->count();
    
    return view('inicio', compact('totalClientes', 'totalVehiculos', 'citasPendientes'));
});

// Rutas de Clientes
Route::get('/clientes', [ClienteController::class, 'index']);
Route::get('/clientes/crear', [ClienteController::class, 'create']);
Route::post('/clientes/guardar', [ClienteController::class, 'store']);

// Rutas de los demás módulos
Route::get('/vehiculos', [VehiculoController::class, 'index']);
Route::get('/citas', [CitaController::class, 'index']);
Route::get('/mecanicos', [MecanicoController::class, 'index']);
Route::get('/facturacion', [FacturacionController::class, 'index']);
Route::get('/quejas', [QuejaController::class, 'index']);
// Ruta para cambiar el estado de la cita
Route::post('/citas/{id}/atender', [CitaController::class, 'marcarAtendido']);