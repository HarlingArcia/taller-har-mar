<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            // Aquí le decimos a MySQL que agregue la nueva columna
            $table->string('mecanico')->nullable()->after('descripcion_falla');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            // Esto es por si queremos deshacer el cambio más adelante
            $table->dropColumn('mecanico');
        });
    }
};