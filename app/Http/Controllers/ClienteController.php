<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Vehiculo;
use App\Models\Cita;

class ClienteController extends Controller
{
    public function index()
    {
        // Extraemos todos los clientes de la base de datos
        $clientes = Cliente::all();
        
        // Los enviamos a la vista
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        // 1. Validaciones automáticas de Laravel (Evita duplicados de cédula y placa)
        $request->validate([
            'nombre' => 'required|string',
            'apellido' => 'required|string',
            'cedula' => 'required|string|unique:clientes,cedula', // No permite duplicar Cliente
            'telefono' => 'required|string',
            'email' => 'nullable|email',
            'lugar' => 'required|string',
            'sexo' => 'required|string',
            'placa' => 'required|string|unique:vehiculos,placa', // No permite duplicar Vehículo
            'marca' => 'required|string',
            'tipo' => 'required|string',
            'fecha_cita' => 'required|date|after:today', // Fuerza a que sea de "un día para otro" (mañana en adelante)
            'descripcion_falla' => 'required|string',
        ], [
            'cedula.unique' => 'Este cliente ya se encuentra registrado en el sistema.',
            'placa.unique' => 'Este vehículo ya se encuentra registrado en el sistema.',
            'fecha_cita.after' => 'La cita debe programarse como mínimo para el día de mañana.',
        ]);

        // 2. Validación manual: Evitar dos citas el mismo día en todo el taller
        $citaExistente = Cita::where('fecha_cita', $request->fecha_cita)->exists();
        
        if ($citaExistente) {
            return back()->withInput()->withErrors(['fecha_cita' => 'El cupo para este día ya está lleno. No se permiten 2 citas el mismo día.']);
        }

        // 3. Si todo está correcto, guardamos de forma encadenada para mantener la integridad:
        
        // Guardar Cliente
        $cliente = Cliente::create($request->all());

        // Guardar Vehículo vinculándolo al cliente creado
        $vehiculo = Vehiculo::create([
            'cliente_id' => $cliente->id,
            'placa' => $request->placa,
            'marca' => $request->marca,
            'tipo' => $request->tipo,
        ]);

        // Guardar Cita vinculándola al vehículo creado
        Cita::create([
            'vehiculo_id' => $vehiculo->id,
            'fecha_cita' => $request->fecha_cita,
            'descripcion_falla' => $request->descripcion_falla,
        ]);

        // Redireccionar con mensaje de éxito
        return redirect('/clientes')->with('success', 'Registro completado con éxito.');
    }
}