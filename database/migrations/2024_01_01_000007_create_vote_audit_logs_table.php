<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN: Tabla de auditoría de cambios en votos
 *
 * Historial inmutable de TODAS las modificaciones a table_results.
 * Cada vez que un delegado cambia un valor de votos (antes o después
 * de enviar), se inserta un registro aquí.
 *
 * PRINCIPIOS DE DISEÑO:
 * - Solo INSERT, nunca UPDATE ni DELETE en esta tabla.
 * - Almacena el valor anterior y el nuevo para facilitar la trazabilidad.
 * - Se registra el IP y el user-agent para detectar accesos sospechosos.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vote_audit_logs', function (Blueprint $table) {
            $table->id();

            // ── Quién hizo el cambio ─────────────────────────────────────────
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');
            // user_id = el delegado que registró los votos

            $table->foreignId('modified_by')
                ->constrained('users')
                ->onDelete('cascade');
            // modified_by = quien ejecutó la acción (puede ser el mismo delegado
            // o un admin que corrija algo en panel de administración)

            // ── Qué se cambió ────────────────────────────────────────────────
            $table->foreignId('table_result_id')
                ->nullable()
                ->constrained('table_results')
                ->onDelete('set null');

            $table->foreignId('candidate_id')
                ->nullable()
                ->constrained('candidates')
                ->onDelete('set null');

            $table->string('campo_modificado', 50);
            // Nombre del campo alterado. Ej: 'votos', 'votos_blanco', 'votos_nulos'

            $table->unsignedInteger('valor_anterior')->default(0);
            $table->unsignedInteger('valor_nuevo')->default(0);

            // ── Contexto del cambio ──────────────────────────────────────────
            $table->enum('accion', ['guardar_borrador', 'enviar_acta', 'correccion_post_envio'])
                ->default('guardar_borrador');

            $table->string('numero_mesa')->nullable();
            // Copia desnormalizada para consultas rápidas sin JOIN

            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->text('motivo')->nullable();
            // Razón de la corrección (obligatorio solo para 'correccion_post_envio')

            // ── Timestamps ───────────────────────────────────────────────────
            // Solo created_at: este registro es inmutable, no tiene updated_at
            $table->timestamp('created_at')->useCurrent();

            // ── Índices para consultas frecuentes ────────────────────────────
            $table->index(['user_id', 'created_at']);
            $table->index(['table_result_id', 'created_at']);
            $table->index('accion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vote_audit_logs');
    }
};
