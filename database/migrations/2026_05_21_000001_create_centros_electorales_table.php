<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centros_electorales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('ciudad');                   // 'bilbao' | 'madrid' | …
            $table->string('codigo')->unique()->nullable(); // Código corto, ej: 'BIL-01'
            $table->string('direccion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centros_electorales');
    }
};
