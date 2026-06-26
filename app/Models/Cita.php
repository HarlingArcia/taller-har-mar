<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $fillable = ['vehiculo_id', 'fecha_cita', 'descripcion_falla', 'estado'];
}
