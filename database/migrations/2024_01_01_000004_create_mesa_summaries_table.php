<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesa_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->unsignedInteger('votos_blanco')->default(0);
            $table->unsignedInteger('votos_nulos')->default(0);
            // votos_totales: entrada MANUAL del delegado desde el acta física.
            // Permite detectar descuadres (más/menos votos que firmas en planilla).
            $table->unsignedInteger('votos_totales')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesa_summaries');
    }
};
