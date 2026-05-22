<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Recrear tabla con dia_semana en lugar de fecha
        Schema::dropIfExists('mesa_asignaciones');

        Schema::create('mesa_asignaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero_mesa', 20);
            $table->string('ciudad', 100);
            $table->string('dia_semana', 10); // lunes, martes, miercoles, jueves, viernes, sabado, domingo
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['numero_mesa', 'ciudad', 'dia_semana']);
            $table->index(['user_id', 'dia_semana']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesa_asignaciones');
        Schema::create('mesa_asignaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero_mesa', 20);
            $table->string('ciudad', 100);
            $table->date('fecha');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['numero_mesa', 'ciudad', 'fecha']);
            $table->index(['user_id', 'fecha']);
        });
    }
};
