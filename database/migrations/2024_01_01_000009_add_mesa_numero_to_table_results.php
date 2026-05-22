<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Agrega mesa_numero a table_results para soportar múltiples mesas
 * por testigo con actas independientes por mesa.
 *
 * Cambia la clave única de (user_id, candidate_id)
 * a (user_id, candidate_id, mesa_numero).
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Añadir la columna (nullable para poder hacer la migración de datos)
        Schema::table('table_results', function (Blueprint $table) {
            $table->string('mesa_numero', 20)->nullable()->after('numero_mesa');
        });

        // 2. Poblar mesa_numero desde la primera mesa asignada del usuario
        $rows = DB::table('table_results')
            ->join('users', 'users.id', '=', 'table_results.user_id')
            ->select('table_results.id', 'users.numero_mesa as user_mesas')
            ->get();

        foreach ($rows as $row) {
            $mesas      = json_decode($row->user_mesas ?? '[]', true) ?: [];
            $firstMesa  = isset($mesas[0]) ? (string) $mesas[0] : '1';
            DB::table('table_results')
                ->where('id', $row->id)
                ->update(['mesa_numero' => $firstMesa]);
        }

        // 3. Rellenar posibles nulos restantes con '1' como fallback
        DB::table('table_results')->whereNull('mesa_numero')->update(['mesa_numero' => '1']);

        // 4. Reemplazar índice único: (user_id, candidate_id) → (user_id, candidate_id, mesa_numero)
        //    SQLite solo permite DROP INDEX por nombre
        DB::statement('DROP INDEX IF EXISTS table_results_user_id_candidate_id_unique');

        Schema::table('table_results', function (Blueprint $table) {
            $table->unique(
                ['user_id', 'candidate_id', 'mesa_numero'],
                'table_results_user_candidate_mesa_unique'
            );
        });
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS table_results_user_candidate_mesa_unique');

        Schema::table('table_results', function (Blueprint $table) {
            $table->unique(['user_id', 'candidate_id']);
            $table->dropColumn('mesa_numero');
        });
    }
};
