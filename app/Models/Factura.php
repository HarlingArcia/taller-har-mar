<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    use HasFactory;
    protected $fillable = ['cita_id', 'monto', 'metodo_pago'];

    // Una factura pertenece a una cita
    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }
}