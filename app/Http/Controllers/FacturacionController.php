<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Factura;
use App\Models\Cita;

class FacturacionController extends Controller
{
    public function index()
    {
        // Traemos solo las citas "Completadas" que AÚN NO tienen factura
        $citasPendientesCobro = Cita::where('estado', 'Completado')
                                    ->doesntHave('factura')
                                    ->with('vehiculo.cliente')
                                    ->get();

        // Traemos el historial de facturas ya cobradas
        $facturas = Factura::with('cita.vehiculo.cliente')->latest()->get();

        return view('facturacion.index', compact('citasPendientesCobro', 'facturas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cita_id' => 'required|exists:citas,id',
            'monto' => 'required|numeric|min:1',
            'metodo_pago' => 'required|string',
        ]);

        Factura::create($request->all());

        return back()->with('success', '¡El pago se ha registrado y la factura fue generada exitosamente!');
    }
}