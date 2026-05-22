<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN: Añadir responsable a mesa_summaries
 *
 * Cada mesa debe registrar el nombre del jurado o persona
 * que está físicamente presente y valida el acta.
 * Este dato es independiente del delegado digital (usuario del sistema).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mesa_summaries', function (Blueprint $table) {
            // Nombre del jurado/persona físicamente presente en la mesa
            // Puede ser diferente al usuario del sistema (el delegado).
            $table->string('nombre_responsable')->nullable()->after('user_id');

            // Número de puesto/colegio donde está ubicada la mesa
            $table->string('ubicacion_mesa')->nullable()->after('nombre_responsable');
        });
    }

    public function down(): void
    {
        Schema::table('mesa_summaries', function (Blueprint $table) {
            $table->dropColumn(['nombre_responsable', 'ubicacion_mesa']);
        });
    }
};
