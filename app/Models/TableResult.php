<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TableResult extends Model
{
    protected $fillable = [
        'user_id',
        'centro_id',
        'candidate_id',
        'votos',
        'numero_mesa',
        'mesa_numero',
        'enviado',
        'enviado_at',
        'ip_envio',
    ];

    protected function casts(): array
    {
        return [
            'enviado'    => 'boolean',
            'enviado_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
