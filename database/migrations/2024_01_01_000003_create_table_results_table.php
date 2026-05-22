<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabla pivote de resultados: registra cuántos votos obtuvo
     * cada candidato en la mesa de un delegado específico.
     *
     * Diseño de seguridad:
     * - La clave única (user_id, candidate_id) garantiza que un delegado
     *   sólo puede tener UN registro de votos por candidato.
     * - Las políticas (Policies) de Laravel verificarán que user_id
     *   coincida siempre con el usuario autenticado.
     */
    public function up(): void
    {
        Schema::create('table_results', function (Blueprint $table) {
            $table->id();

            // --- Relaciones ---
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');
            // Si se elimina el delegado, se eliminan sus resultados.

            $table->foreignId('candidate_id')
                ->constrained('candidates')
                ->onDelete('cascade');
            // Si se elimina un candidato, se eliminan sus votos.

            // --- Datos del voto ---
            $table->unsignedInteger('votos')->default(0);
            // Los votos nunca pueden ser negativos.

            // --- Metadatos de auditoría ---
            $table->string('numero_mesa')->nullable();
            // Copia desnormalizada del número de mesa para consultas rápidas
            // sin necesidad de hacer JOIN con users.

            $table->boolean('enviado')->default(false);
            // Indica si el delegado ya "cerró" y envió su acta.
            // Un acta enviada no puede ser modificada.

            $table->timestamp('enviado_at')->nullable();
            // Fecha y hora exacta del envío para auditoría.

            $table->string('ip_envio')->nullable();
            // IP desde la que se realizó el envío final.

            // --- Clave única de seguridad ---
            $table->unique(['user_id', 'candidate_id']);
            // CRÍTICO: Un delegado no puede tener dos registros
            // para el mismo candidato en su mesa.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_results');
    }
};
