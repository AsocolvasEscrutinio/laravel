<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabla de usuarios: Administrador y Delegados de mesa.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // --- Campos de identidad colombiana ---
            $table->string('cedula', 12)->unique()->nullable();
            // La cédula colombiana tiene entre 5 y 10 dígitos.
            // Se permite null para el usuario Admin que no tiene cédula.

            $table->string('name');
            $table->string('email')->unique()->nullable();
            // El email es opcional; el delegado se identifica con cédula y teléfono.

            $table->date('fecha_nacimiento')->nullable();
            $table->string('telefono', 15)->nullable();
            // Formato: +573001234567 (con indicativo)

            // --- Rol del usuario ---
            $table->enum('role', ['admin', 'testigo'])->default('testigo');

            // --- Número de mesa asignada (para el delegado) ---
            $table->string('numero_mesa')->nullable();
            // Ej: "Mesa 01 - Colegio Simón Bolívar"

            // --- Autenticación ---
            $table->string('password');
            $table->rememberToken();

            // --- OTP para validación de teléfono ---
            $table->string('otp_code', 6)->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->boolean('telefono_verificado')->default(false);

            // --- Estado de la cuenta ---
            $table->boolean('activo')->default(false);
            // Un delegado queda inactivo hasta verificar su OTP.

            $table->timestamps();
        });

        // Tablas estándar de Laravel para tokens y contraseñas
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
