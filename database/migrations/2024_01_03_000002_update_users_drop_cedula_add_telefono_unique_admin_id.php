<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Eliminar índice y columna cedula
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_cedula_unique');
            $table->dropColumn('cedula');
        });

        // 2. Hacer telefono único y añadir admin_id
        Schema::table('users', function (Blueprint $table) {
            $table->unique('telefono');
            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');
            $table->dropUnique(['telefono']);
            $table->string('cedula', 20)->nullable()->unique()->after('apellidos');
        });
    }
};
