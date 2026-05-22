<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_results', function (Blueprint $table) {
            $table->foreignId('centro_id')
                ->nullable()
                ->after('mesa_numero')
                ->constrained('centros_electorales')
                ->nullOnDelete();
        });

        Schema::table('mesa_summaries', function (Blueprint $table) {
            $table->foreignId('centro_id')
                ->nullable()
                ->after('mesa_numero')
                ->constrained('centros_electorales')
                ->nullOnDelete();

            // Papeletas físicas introducidas en la urna antes del escrutinio.
            // Permite calcular el descuadre de participación: votos_esperados − votos_totales
            $table->unsignedInteger('votos_esperados')
                ->default(0)
                ->after('votos_totales');
        });
    }

    public function down(): void
    {
        Schema::table('table_results', function (Blueprint $table) {
            $table->dropForeign(['centro_id']);
            $table->dropColumn('centro_id');
        });

        Schema::table('mesa_summaries', function (Blueprint $table) {
            $table->dropForeign(['centro_id']);
            $table->dropColumn(['centro_id', 'votos_esperados']);
        });
    }
};
