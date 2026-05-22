<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'partido',
        'numero_lista',
        'foto_path',
        'color_partido',
        'activo',
        'orden',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'orden'  => 'integer',
        ];
    }

    // =========================================================================
    // RELACIONES
    // =========================================================================

    /**
     * Un candidato tiene muchos registros de resultados de mesa.
     * A través de esta relación, el admin puede sumar votos de TODAS las mesas.
     */
    public function tableResults(): HasMany
    {
        return $this->hasMany(TableResult::class, 'candidate_id');
    }

    // =========================================================================
    // SCOPES (filtros reutilizables)
    // =========================================================================

    /**
     * Scope para obtener sólo candidatos activos, ordenados.
     * Uso: Candidate::activos()->get()
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true)->orderBy('orden');
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    /**
     * Retorna la URL pública de la foto del candidato.
     * Si no tiene foto, retorna una imagen placeholder genérica.
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto_path && Storage::disk('public')->exists($this->foto_path)) {
            return Storage::disk('public')->url($this->foto_path);
        }

        // Placeholder con las iniciales del candidato usando ui-avatars.com
        $nombre = urlencode($this->nombre);
        $color  = ltrim($this->color_partido, '#');
        return "https://ui-avatars.com/api/?name={$nombre}&background={$color}&color=fff&size=200&bold=true";
    }

    /**
     * Suma el total de votos de este candidato en TODAS las mesas.
     * Para el dashboard del Admin.
     */
    public function getTotalVotosAttribute(): int
    {
        return (int) $this->tableResults()->sum('votos');
    }

    /**
     * Suma el total de votos SÓLO de mesas con acta enviada (confirmada).
     */
    public function getTotalVotosConfirmadosAttribute(): int
    {
        return (int) $this->tableResults()
            ->where('enviado', true)
            ->sum('votos');
    }
}
