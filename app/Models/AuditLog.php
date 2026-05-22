<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false;
    const UPDATED_AT = null;

    protected $table = 'audit_logs';

    protected $fillable = ['user_id', 'accion', 'detalles'];

    protected function casts(): array
    {
        return [
            'detalles'   => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Registra una acción en el historial de auditoría.
     */
    public static function registrar(string $accion, ?array $detalles = null): void
    {
        static::create([
            'user_id' => auth()->id(),
            'accion'  => $accion,
            'detalles'=> $detalles,
        ]);
    }
}
