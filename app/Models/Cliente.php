<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = ['nombre', 'apellido', 'cedula', 'telefono', 'email', 'lugar', 'sexo'];

public function vehiculos() {
    return $this->hasMany(Vehiculo::class);
}
}