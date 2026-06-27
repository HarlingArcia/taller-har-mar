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
        // Trae los clientes junto con sus vehículos de la base de datos
        $clientes = Cliente::with('vehiculos')->get();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        // 1. Validaciones automáticas de Laravel (Evita duplicados y valida el nuevo campo mecánico)
        $request->validate([
            'nombre' => 'required|string',
            'apellido' => 'required|string',
            'cedula' => 'required|string|unique:clientes,cedula', 
            'telefono' => 'required|string',
            'email' => 'nullable|email',
            'lugar' => 'required|string',
            'sexo' => 'required|string',
            'placa' => 'required|string|unique:vehiculos,placa', 
            'marca' => 'required|string',
            'tipo' => 'required|string',
            'fecha_cita' => 'required|date|after:today', 
            'descripcion_falla' => 'required|string',
            'mecanico' => 'required|string', // Validación del nuevo campo mecánico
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

        // 3. Guardar de forma encadenada en MySQL para mantener la integridad:
        
        // Guardar el Cliente
        $cliente = Cliente::create($request->all());

        // Guardar el Vehículo vinculándolo al cliente creado
        $vehiculo = Vehiculo::create([
            'cliente_id' => $cliente->id,
            'placa' => $request->placa,
            'marca' => $request->marca,
            'tipo' => $request->tipo,
        ]);

        // Guardar la Cita vinculándola al vehículo y asignando el mecánico escogido
        Cita::create([
            'vehiculo_id' => $vehiculo->id,
            'fecha_cita' => $request->fecha_cita,
            'descripcion_falla' => $request->descripcion_falla,
            'mecanico' => $request->mecanico, // Guarda el nombre del mecánico
        ]);

        // Redireccionar a la tabla de clientes con mensaje de éxito
        return redirect('/clientes')->with('success', 'Registro completado con éxito.');
    }
}