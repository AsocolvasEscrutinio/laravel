<?php

namespace App\Models;

use App\Models\MesaSummary;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Los atributos que se pueden asignar masivamente.
     * Se listan explícitamente para mayor seguridad (whitelist).
     */
    protected $fillable = [
        'name',
        'apellidos',
        'username',
        'email',
        'fecha_nacimiento',
        'telefono',
        'ciudad',
        'centro_id',
        'role',
        'permisos',
        'numero_mesa',
        'admin_id',
        'password',
        'otp_code',
        'otp_expires_at',
        'telefono_verificado',
        'activo',
    ];

    /**
     * Los atributos que se ocultarán en las serializaciones (JSON/Array).
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp_code', // El OTP nunca se expone en respuestas JSON
    ];

    /**
     * Castings automáticos de tipos.
     */
    protected function casts(): array
    {
        return [
            'fecha_nacimiento'    => 'date',
            'otp_expires_at'      => 'datetime',
            'telefono_verificado' => 'boolean',
            'activo'              => 'boolean',
            'password'            => 'hashed',
            'numero_mesa'         => 'array',
            'permisos'            => 'array',
        ];
    }

    /**
     * Devuelve los números de mesa como array limpio.
     * Prioriza mesa_asignaciones (nuevo sistema) si están cargadas,
     * y cae en numero_mesa (JSON, sistema legado) si no.
     */
    public function getMesasAttribute(): array
    {
        if ($this->relationLoaded('mesaAsignaciones') && $this->mesaAsignaciones->isNotEmpty()) {
            return $this->mesaAsignaciones->pluck('numero_mesa')->unique()->values()->toArray();
        }
        $raw = $this->numero_mesa;
        if (is_array($raw)) {
            return array_values(array_filter($raw, fn($m) => $m !== null && $m !== ''));
        }
        if ($raw === null || $raw === '') {
            return [];
        }
        return [(string) $raw];
    }

    /**
     * Devuelve las mesas como texto para mostrar (ej: "1, 2, 3").
     */
    public function getMesasTextoAttribute(): string
    {
        $mesas = $this->getMesasAttribute();
        return $mesas ? implode(', ', $mesas) : 'Sin asignar';
    }

    // =========================================================================
    // RELACIONES
    // =========================================================================

    /**
     * Un delegado tiene muchos resultados de mesa.
     * Relación: users -> table_results (1 a N)
     */
    public function centroElectoral(): BelongsTo
    {
        return $this->belongsTo(CentroElectoral::class, 'centro_id');
    }

    public function tableResults(): HasMany
    {
        return $this->hasMany(TableResult::class, 'user_id');
    }

    public function mesaSummary(): HasOne
    {
        return $this->hasOne(MesaSummary::class, 'user_id');
    }

    public function mesaSummaries(): HasMany
    {
        return $this->hasMany(MesaSummary::class, 'user_id');
    }

    public function mesaAsignaciones(): HasMany
    {
        return $this->hasMany(MesaAsignacion::class, 'user_id');
    }

    public function mesasHoy(): HasMany
    {
        $dias = ['domingo', 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado'];
        $diaHoy = $dias[now()->dayOfWeek]; // Carbon: 0=domingo, 1=lunes, ..., 6=sabado
        return $this->hasMany(MesaAsignacion::class, 'user_id')
            ->where('dia_semana', $diaHoy);
    }

    public function adminAsignado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function testigosAsignados(): HasMany
    {
        return $this->hasMany(User::class, 'admin_id');
    }

    /**
     * Verifica si un número de mesa individual ya fue enviado.
     */
    public function mesaNumeroEnviada(string $mesaNumero): bool
    {
        return $this->tableResults()
            ->where('mesa_numero', $mesaNumero)
            ->where('enviado', true)
            ->exists();
    }

    // =========================================================================
    // HELPERS DE ROL (evitan comparar strings directamente en el código)
    // =========================================================================

    /**
     * ¿Es este usuario un Administrador?
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Comprueba un permiso granular.
     * Si $permisos es null (admin sin restricciones) devuelve true para cualquier permiso.
     */
    public function tienePermiso(string $permiso): bool
    {
        if ($this->permisos === null) {
            return true; // Admin bootstrapped → acceso total
        }
        return in_array($permiso, $this->permisos, true);
    }

    /**
     * ¿Es este usuario un Delegado de mesa?
     */
    public function isTestigo(): bool
    {
        return $this->role === 'testigo';
    }

    // =========================================================================
    // HELPERS DE OTP
    // =========================================================================

    /**
     * Genera y guarda un nuevo código OTP de 6 dígitos.
     * El OTP expira en 10 minutos.
     *
     * @return string El código OTP generado (para enviarlo por SMS).
     */
    public function generarOtp(): string
    {
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->update([
            'otp_code'       => $code,
            'otp_expires_at' => Carbon::now()->addMinutes(10),
        ]);

        return $code;
    }

    /**
     * Valida si el código OTP proporcionado es correcto y no ha expirado.
     *
     * @param string $code El código ingresado por el usuario.
     * @return bool True si el OTP es válido.
     */
    public function validarOtp(string $code): bool
    {
        return $this->otp_code === $code
            && $this->otp_expires_at !== null
            && $this->otp_expires_at->isFuture();
    }

    /**
     * Limpia el OTP después de una validación exitosa.
     * Activa la cuenta del delegado.
     */
    public function activarCuenta(): void
    {
        $this->update([
            'otp_code'            => null,
            'otp_expires_at'      => null,
            'telefono_verificado' => true,
            'activo'              => true,
        ]);
    }

    // =========================================================================
    // HELPERS DE ESTADO DE MESA
    // =========================================================================

    /**
     * Verifica si el delegado ya envió su acta final.
     * Si cualquiera de sus resultados está marcado como enviado,
     * toda la mesa se considera cerrada.
     */
    public function mesaEnviada(): bool
    {
        return $this->tableResults()->where('enviado', true)->exists();
    }

    /**
     * Obtiene el total de votos registrados por este delegado.
     */
    public function totalVotos(): int
    {
        return (int) $this->tableResults()->sum('votos');
    }
}
