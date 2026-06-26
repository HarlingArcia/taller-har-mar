<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class MecanicoController extends Controller
{
    public function index()
    {
        $mecanicos = [
            ['nombre' => 'Roberto Sánchez', 'especialidad' => 'Motor y Transmisión', 'experiencia' => '10 años'],
            ['nombre' => 'Luis Pérez', 'especialidad' => 'Frenos y Suspensión', 'experiencia' => '5 años'],
            ['nombre' => 'Mario Gómez', 'especialidad' => 'Electricidad Automotriz', 'experiencia' => '8 años'],
            ['nombre' => 'Ana Torres', 'especialidad' => 'Mantenimiento General', 'experiencia' => '4 años'],
        ];
        return view('mecanicos.index', compact('mecanicos'));
    }
}
