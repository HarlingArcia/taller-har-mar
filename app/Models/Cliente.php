<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    // Los campos que permitimos guardar
    protected $fillable = ['nombre', 'apellido', 'cedula', 'telefono', 'email', 'lugar', 'sexo'];

    // LA RELACIÓN (Fíjate que está ANTES de la última llave de abajo)
    public function vehiculos()
    {
        return $this->hasMany(Vehiculo::class);
    }
}