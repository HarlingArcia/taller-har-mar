<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;

class CitaController extends Controller
{
    public function index()
    {
        $pendientes = Cita::where('estado', 'Pendiente')->get();
        $atendidas = Cita::where('estado', 'Completado')->get(); 
        
        return view('citas.index', compact('pendientes', 'atendidas'));
    }

    // NUEVA FUNCIÓN PARA EL BOTÓN
    public function marcarAtendido($id)
    {
        // Busca la cita en la base de datos
        $cita = Cita::findOrFail($id);
        
        // Cambia el estado
        $cita->estado = 'Completado';
        $cita->save();

        // Regresa a la pantalla con un mensaje de éxito
        return back()->with('success', 'La cita fue marcada como atendida correctamente.');
    }
}