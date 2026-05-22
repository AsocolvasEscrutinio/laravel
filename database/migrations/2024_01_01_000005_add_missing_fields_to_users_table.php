<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN: Campos faltantes en la tabla users
 *
 * Añade los campos obligatorios según los requerimientos del sistema:
 * - apellidos   : Separado del nombre para búsquedas y reportes precisos.
 * - username    : Identificador único de acceso (login alternativo).
 * - ciudad      : Ubicación del testigo/delegado (Madrid, Bilbao, u otra).
 *
 * NOTA SOBRE LA ARQUITECTURA:
 * El campo `numero_mesa` ya existe como JSON en la tabla. Si se desea
 * normalizar, se recomienda crear una tabla `mesas` y una tabla pivote
 * `mesa_user`. Para esta fase, el JSON es suficiente y reduce la complejidad.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Apellidos separados del nombre
            // Permite construir "Nombre Apellidos" o buscar por apellido individualmente.
            $table->string('apellidos')->nullable()->after('name');

            // Nombre de usuario único para login (alternativo a cédula)
            // El Admin lo asigna al crear el usuario.
            $table->string('username', 50)->unique()->nullable()->after('apellidos');

            // Ciudad/Zona del testigo electoral
            // Valores sugeridos: 'madrid', 'bilbao', 'otra'
            // Se almacena como string libre para permitir valores personalizados.
            $table->string('ciudad', 100)->nullable()->after('telefono');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['apellidos', 'username', 'ciudad']);
        });
    }
};
