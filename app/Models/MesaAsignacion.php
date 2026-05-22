<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MesaAsignacion extends Model
{
    const DIAS = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];

    protected $table = 'mesa_asignaciones';

    protected $fillable = [
        'user_id',
        'numero_mesa',
        'ciudad',
        'dia_semana',
        'created_by',
    ];

    protected function casts(): array
    {
        return [];
    }

    public function testigo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
