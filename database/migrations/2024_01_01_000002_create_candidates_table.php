<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabla de candidatos con su partido y foto.
     */
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();

            $table->string('nombre');
            // Nombre completo del candidato. Ej: "Gustavo Petro Urrego"

            $table->string('partido');
            // Nombre del partido o coalición. Ej: "Colombia Humana"

            $table->string('numero_lista')->nullable();
            // Número del tarjetón. Ej: "11"

            $table->string('foto_path')->nullable();
            // Ruta relativa al storage. Ej: "candidates/petro.jpg"

            $table->string('color_partido', 7)->default('#3B82F6');
            // Color HEX para identificar visualmente al partido en la UI.

            $table->boolean('activo')->default(true);
            // Permite ocultar candidatos sin borrarlos de la BD.

            $table->integer('orden')->default(0);
            // Orden de aparición en la pantalla de conteo.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
