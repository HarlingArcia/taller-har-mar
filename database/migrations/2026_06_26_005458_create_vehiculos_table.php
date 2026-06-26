<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('vehiculos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
        $table->string('placa')->unique(); // 'unique' evita duplicar vehículos con la misma placa
        $table->string('marca');
        $table->string('tipo'); // Ej: Sedán, Camioneta, Moto
        $table->timestamps();
    });
}
};
