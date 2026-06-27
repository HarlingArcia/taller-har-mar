<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    use HasFactory;

    // Los campos que permitimos guardar
    protected $fillable = ['cliente_id', 'placa', 'marca', 'tipo'];

    // LA RELACIÓN (Igualmente, ANTES de la última llave)
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}