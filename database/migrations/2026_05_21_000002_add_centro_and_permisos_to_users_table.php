<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // FK al centro electoral (solo delegados; admins lo dejan null)
            $table->foreignId('centro_id')
                ->nullable()
                ->after('ciudad')
                ->constrained('centros_electorales')
                ->nullOnDelete();

            // Permisos granulares en JSON, ej: ['puede_editar_actas', 'puede_auditar_descuadres', 'puede_crear_admins']
            // null → sin restricciones (admin bootstrapped con acceso total)
            $table->json('permisos')
                ->nullable()
                ->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['centro_id']);
            $table->dropColumn(['centro_id', 'permisos']);
        });
    }
};
