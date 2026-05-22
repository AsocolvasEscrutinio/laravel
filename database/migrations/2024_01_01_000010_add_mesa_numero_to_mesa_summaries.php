<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Agrega mesa_numero a mesa_summaries para que cada número de mesa
 * tenga su propio resumen (blanco/nulos/totales/notas).
 *
 * Cambia la clave única de user_id → (user_id, mesa_numero).
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Añadir columna
        Schema::table('mesa_summaries', function (Blueprint $table) {
            $table->string('mesa_numero', 20)->nullable()->after('user_id');
        });

        // 2. Poblar desde la primera mesa del usuario
        $rows = DB::table('mesa_summaries')
            ->join('users', 'users.id', '=', 'mesa_summaries.user_id')
            ->select('mesa_summaries.id', 'users.numero_mesa as user_mesas')
            ->get();

        foreach ($rows as $row) {
            $mesas     = json_decode($row->user_mesas ?? '[]', true) ?: [];
            $firstMesa = isset($mesas[0]) ? (string) $mesas[0] : '1';
            DB::table('mesa_summaries')
                ->where('id', $row->id)
                ->update(['mesa_numero' => $firstMesa]);
        }

        // 3. Rellenar nulos restantes
        DB::table('mesa_summaries')->whereNull('mesa_numero')->update(['mesa_numero' => '1']);

        // 4. Reemplazar índice único: user_id → (user_id, mesa_numero)
        DB::statement('DROP INDEX IF EXISTS mesa_summaries_user_id_unique');

        Schema::table('mesa_summaries', function (Blueprint $table) {
            $table->unique(
                ['user_id', 'mesa_numero'],
                'mesa_summaries_user_mesa_unique'
            );
        });
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS mesa_summaries_user_mesa_unique');

        Schema::table('mesa_summaries', function (Blueprint $table) {
            $table->dropColumn('mesa_numero');
            $table->unique('user_id');
        });
    }
};
