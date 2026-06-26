<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('citas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('vehiculo_id')->constrained('vehiculos')->onDelete('cascade');
        $table->date('fecha_cita'); // Usamos 'date' en lugar de 'dateTime' para validar por días completos
        $table->text('descripcion_falla');
        $table->string('estado')->default('Pendiente');
        $table->timestamps();
    });
}
};
