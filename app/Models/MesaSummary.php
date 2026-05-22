<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MesaSummary extends Model
{
    protected $fillable = [
        'user_id',
        'centro_id',
        'mesa_numero',
        'nombre_responsable',
        'ubicacion_mesa',
        'votos_blanco',
        'votos_nulos',
        'votos_totales',
        'votos_esperados',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'votos_blanco'    => 'integer',
            'votos_nulos'     => 'integer',
            'votos_totales'   => 'integer',
            'votos_esperados' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
