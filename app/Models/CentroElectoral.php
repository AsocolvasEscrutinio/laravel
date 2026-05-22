<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CentroElectoral extends Model
{
    protected $table = 'centros_electorales';

    protected $fillable = [
        'nombre',
        'ciudad',
        'codigo',
        'direccion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    // ── Relaciones ────────────────────────────────────────────────────────────

    public function delegados(): HasMany
    {
        return $this->hasMany(User::class, 'centro_id');
    }

    public function tableResults(): HasMany
    {
        return $this->hasMany(TableResult::class, 'centro_id');
    }

    public function mesaSummaries(): HasMany
    {
        return $this->hasMany(MesaSummary::class, 'centro_id');
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    /**
     * Etiqueta legible para selects: "Bilbao — Centro Cívico Bilbao La Vieja"
     */
    public function getLabelAttribute(): string
    {
        return ucfirst($this->ciudad) . ' — ' . $this->nombre;
    }
}
