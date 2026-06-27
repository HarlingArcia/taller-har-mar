<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $fillable = ['vehiculo_id', 'fecha_cita', 'descripcion_falla', 'estado', 'mecanico'];

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    public function factura()
    {
        return $this->hasOne(Factura::class);
    }
}