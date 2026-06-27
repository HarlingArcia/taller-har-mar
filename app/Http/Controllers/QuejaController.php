<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Queja;

class QuejaController extends Controller
{
    public function index()
    {
        return view('quejas.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'mensaje' => 'required|string',
        ]);

        Queja::create($request->all());

        return back()->with('success', '¡Gracias! Su reseña se ha enviado y publicado exitosamente.');
    }
}