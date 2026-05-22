<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo para el historial de auditoría de cambios en votos.
 * Este modelo es SOLO DE INSERCIÓN. Nunca se actualiza ni elimina.
 */
class VoteAuditLog extends Model
{
    // Sin updated_at porque el log es inmutable
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'modified_by',
        'table_result_id',
        'candidate_id',
        'campo_modificado',
        'valor_anterior',
        'valor_nuevo',
        'accion',
        'numero_mesa',
        'ip_address',
        'user_agent',
        'motivo',
    ];

    protected function casts(): array
    {
        return [
            'valor_anterior' => 'integer',
            'valor_nuevo'    => 'integer',
            'created_at'     => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function modificadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'modified_by');
    }

    public function tableResult(): BelongsTo
    {
        return $this->belongsTo(TableResult::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    /**
     * Registra un cambio en los votos de una mesa.
     * Método estático de conveniencia para usar en cualquier parte del código.
     *
     * Uso:
     *   VoteAuditLog::registrar(
     *       tableResult: $result,
     *       campo: 'votos',
     *       anterior: 10,
     *       nuevo: 12,
     *       accion: 'correccion_post_envio',
     *       motivo: 'Error de transcripción en el acta física'
     *   );
     */
    public static function registrar(
        TableResult $tableResult,
        string $campo,
        int $anterior,
        int $nuevo,
        string $accion = 'guardar_borrador',
        ?string $motivo = null
    ): self {
        $editor = auth()->user();

        return self::create([
            'user_id'          => $tableResult->user_id,
            'modified_by'      => $editor->id,
            'table_result_id'  => $tableResult->id,
            'candidate_id'     => $tableResult->candidate_id,
            'campo_modificado' => $campo,
            'valor_anterior'   => $anterior,
            'valor_nuevo'      => $nuevo,
            'accion'           => $accion,
            'numero_mesa'      => $tableResult->numero_mesa,
            'ip_address'       => request()->ip(),
            'user_agent'       => request()->userAgent(),
            'motivo'           => $motivo,
        ]);
    }
}
