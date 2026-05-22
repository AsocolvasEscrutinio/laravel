<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mesa_summaries', function (Blueprint $table) {
            // Campo de notas/hallazgos del testigo en la mesa (opcional, para el jurado)
            $table->text('notas')->nullable()->after('votos_totales');
        });
    }

    public function down(): void
    {
        Schema::table('mesa_summaries', function (Blueprint $table) {
            $table->dropColumn('notas');
        });
    }
};
