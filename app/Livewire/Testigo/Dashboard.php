<?php

namespace App\Livewire\Testigo;

use App\Models\Candidate;
use App\Models\MesaSummary;
use App\Models\TableResult;
use App\Models\VoteAuditLog;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public array  $votos          = [];
    public int    $votoBlanco     = 0;
    public int    $votosNulos     = 0;
    public        $votosTotales   = 0;
    public int    $votosEsperados = 0;  // Papeletas físicas en urna (para descuadre de participación)
    public string $notas          = '';
    public bool   $enviado        = false;
    public bool   $modoCorreccion = false;
    public string $mesaActiva     = '';
    public bool   $sinMesas       = false;

    /** Caché en memoria: preserva los datos de cada mesa mientras el usuario navega entre tabs */
    public array $mesaCache    = [];
    /** Mesas asignadas al testigo (string), cargado en mount para no repetir consultas */
    public array $mesasUsuario = [];

    public function mount(): void
    {
        if (! Auth::check() || ! Auth::user()->isTestigo()) {
            abort(403, 'Acceso no autorizado.');
        }

        // Mesas: prioridad hoy (dia_semana), fallback a todas las asignadas
        $user  = Auth::user();
        $mesas = $user->mesasHoy()->pluck('numero_mesa')->toArray();
        if (empty($mesas)) {
            $mesas = $user->mesaAsignaciones()->distinct()->pluck('numero_mesa')->toArray();
        }
        $this->mesasUsuario = array_values(array_map('strval', $mesas));

        if (empty($this->mesasUsuario)) {
            $this->sinMesas = true;
            return;
        }

        $this->mesaActiva = $this->mesasUsuario[0];
        $this->cargarDatosMesa();
    }

    public function seleccionarMesa(string $mesa): void
    {
        if (! in_array($mesa, $this->mesasUsuario, true) || $mesa === $this->mesaActiva) {
            return;
        }

        // Preservar datos actuales en caché antes de cambiar de mesa
        $this->guardarEnCache($this->mesaActiva);

        $this->mesaActiva     = $mesa;
        $this->modoCorreccion = false;

        // Restaurar desde caché si el usuario ya visitó esta mesa, si no cargar de DB
        if (isset($this->mesaCache[$mesa])) {
            $this->cargarDesdeCache($mesa);
        } else {
            $this->cargarDatosMesa();
        }
    }

    private function guardarEnCache(string $mesa): void
    {
        $this->mesaCache[$mesa] = [
            'votos'          => $this->votos,
            'votoBlanco'     => $this->votoBlanco,
            'votosNulos'     => $this->votosNulos,
            'votosTotales'   => $this->votosTotales,
            'votosEsperados' => $this->votosEsperados,
            'notas'          => $this->notas,
            'enviado'        => $this->enviado,
        ];
    }

    private function cargarDesdeCache(string $mesa): void
    {
        $c                      = $this->mesaCache[$mesa];
        $this->votos            = $c['votos'];
        $this->votoBlanco       = $c['votoBlanco'];
        $this->votosNulos       = $c['votosNulos'];
        $this->votosTotales     = $c['votosTotales'];
        $this->votosEsperados   = $c['votosEsperados'] ?? 0;
        $this->notas            = $c['notas'];
        $this->enviado          = $c['enviado'];
    }

    private function cargarDatosMesa(): void
    {
        $user = Auth::user();

        $this->enviado = $user->tableResults()
            ->where('mesa_numero', $this->mesaActiva)
            ->where('enviado', true)
            ->exists();

        $this->votos = [];
        foreach (Candidate::activos()->get() as $candidate) {
            $result = TableResult::where('user_id', $user->id)
                ->where('candidate_id', $candidate->id)
                ->where('mesa_numero', $this->mesaActiva)
                ->first();
            $this->votos[(string) $candidate->id] = $result ? (int) $result->votos : 0;
        }

        $summary = MesaSummary::where('user_id', $user->id)
            ->where('mesa_numero', $this->mesaActiva)
            ->first();

        if ($summary) {
            $this->votoBlanco     = $summary->votos_blanco;
            $this->votosNulos     = $summary->votos_nulos;
            $this->votosTotales   = $summary->votos_totales;
            $this->votosEsperados = $summary->votos_esperados ?? 0;
            $this->notas          = $summary->notas ?? '';
        } else {
            $this->votoBlanco     = 0;
            $this->votosNulos     = 0;
            $this->votosTotales   = 0;
            $this->votosEsperados = 0;
            $this->notas          = '';
        }

        // Guardar en caché para que los cambios posteriores no se pierdan al cambiar de mesa
        $this->guardarEnCache($this->mesaActiva);
    }

    public function activarCorreccion(): void
    {
        $this->modoCorreccion = true;
    }

    public function cancelarCorreccion(): void
    {
        $this->modoCorreccion = false;
        // Recargar desde DB para descartar los cambios de la corrección
        unset($this->mesaCache[$this->mesaActiva]);
        $this->cargarDatosMesa();
    }

    // ── Incrementar / decrementar por candidato ───────────────────────────────

    public function incrementar(int $candidateId): void
    {
        if ($this->enviado && ! $this->modoCorreccion) return;
        $key = (string) $candidateId;
        $this->votos[$key] = min(9999, ((int) ($this->votos[$key] ?? 0)) + 1);
    }

    public function decrementar(int $candidateId): void
    {
        if ($this->enviado && ! $this->modoCorreccion) return;
        $key = (string) $candidateId;
        $this->votos[$key] = max(0, ((int) ($this->votos[$key] ?? 0)) - 1);
    }

    public function incrementarBlanco(): void
    {
        if ($this->enviado && ! $this->modoCorreccion) return;
        $this->votoBlanco = min(9999, $this->votoBlanco + 1);
    }

    public function decrementarBlanco(): void
    {
        if ($this->enviado && ! $this->modoCorreccion) return;
        $this->votoBlanco = max(0, $this->votoBlanco - 1);
    }

    public function incrementarNulos(): void
    {
        if ($this->enviado && ! $this->modoCorreccion) return;
        $this->votosNulos = min(9999, $this->votosNulos + 1);
    }

    public function decrementarNulos(): void
    {
        if ($this->enviado && ! $this->modoCorreccion) return;
        $this->votosNulos = max(0, $this->votosNulos - 1);
    }

    // ── Normalizar vacío → 0 cuando el usuario borra el contenido del input ────

    public function updatedVotos($value, $key): void
    {
        $this->votos[(string) $key] = ($value === '' || $value === null) ? 0 : max(0, (int) $value);
    }

    public function updatedVotoBlanco($value): void
    {
        $this->votoBlanco = ($value === '' || $value === null) ? 0 : max(0, (int) $value);
    }

    public function updatedVotosNulos($value): void
    {
        $this->votosNulos = ($value === '' || $value === null) ? 0 : max(0, (int) $value);
    }

    public function updatedVotosTotales($value): void
    {
        $this->votosTotales = ($value === '' || $value === null) ? 0 : max(0, (int) $value);
    }

    // ── Guardar borrador ─────────────────────────────────────────────────────

    public function guardar(): void
    {
        $this->normalize();
        $this->validate(
            [
                'votos.*'      => 'required|integer|min:0|max:9999',
                'votoBlanco'   => 'required|integer|min:0|max:9999',
                'votosNulos'   => 'required|integer|min:0|max:9999',
                'votosTotales' => 'required|integer|min:0|max:99999',
                'notas'        => 'nullable|string|max:1000',
            ],
            [
                'votos.*.required'      => 'Ingrese los votos de cada candidato.',
                'votos.*.min'           => 'Los votos no pueden ser negativos.',
                'votosTotales.required' => 'Ingrese el total del acta física.',
            ]
        );

        $user = Auth::user();

        foreach ($this->votos as $candidateId => $count) {
            TableResult::updateOrCreate(
                [
                    'user_id'      => $user->id,
                    'candidate_id' => (int) $candidateId,
                    'mesa_numero'  => $this->mesaActiva,
                ],
                [
                    'votos'       => (int) $count,
                    'numero_mesa' => implode(', ', $this->mesasUsuario),
                    'centro_id'   => $user->centro_id,
                ]
            );
        }

        MesaSummary::updateOrCreate(
            ['user_id' => $user->id, 'mesa_numero' => $this->mesaActiva],
            [
                'votos_blanco'    => $this->votoBlanco,
                'votos_nulos'     => $this->votosNulos,
                'votos_totales'   => $this->votosTotales,
                'votos_esperados' => $this->votosEsperados,
                'notas'           => $this->notas,
                'centro_id'       => $user->centro_id,
            ]
        );

        // Actualizar caché con los datos recién guardados
        $this->guardarEnCache($this->mesaActiva);

        session()->flash('guardado', 'Mesa ' . $this->mesaActiva . ': datos guardados correctamente.');
    }

    // ── Enviar acta final ────────────────────────────────────────────────────

    public function enviar(): void
    {
        $this->normalize();
        $this->validate(
            [
                'votos.*'      => 'required|integer|min:0|max:9999',
                'votoBlanco'   => 'required|integer|min:0|max:9999',
                'votosNulos'   => 'required|integer|min:0|max:9999',
                'votosTotales' => 'required|integer|min:1|max:99999',
                'notas'        => 'nullable|string|max:1000',
            ],
            [
                'votosTotales.min' => 'Debes ingresar el total de votos del acta física antes de enviar.',
            ]
        );

        $user   = Auth::user();
        $accion = $this->enviado ? 'correccion_post_envio' : 'enviar_acta';

        foreach ($this->votos as $candidateId => $count) {
            $existing = TableResult::where('user_id', $user->id)
                ->where('candidate_id', (int) $candidateId)
                ->where('mesa_numero', $this->mesaActiva)
                ->first();

            // Registrar auditoría si es corrección y el valor cambió
            if ($this->enviado && $existing && $existing->votos !== (int) $count) {
                VoteAuditLog::registrar(
                    tableResult: $existing,
                    campo: 'votos',
                    anterior: $existing->votos,
                    nuevo: (int) $count,
                    accion: $accion,
                );
            }

            TableResult::updateOrCreate(
                [
                    'user_id'      => $user->id,
                    'candidate_id' => (int) $candidateId,
                    'mesa_numero'  => $this->mesaActiva,
                ],
                [
                    'votos'       => (int) $count,
                    'numero_mesa' => implode(', ', $this->mesasUsuario),
                    'centro_id'   => $user->centro_id,
                    'enviado'     => true,
                    'enviado_at'  => now(),
                    'ip_envio'    => request()->ip(),
                ]
            );
        }

        MesaSummary::updateOrCreate(
            ['user_id' => $user->id, 'mesa_numero' => $this->mesaActiva],
            [
                'votos_blanco'    => $this->votoBlanco,
                'votos_nulos'     => $this->votosNulos,
                'votos_totales'   => $this->votosTotales,
                'votos_esperados' => $this->votosEsperados,
                'notas'           => $this->notas,
                'centro_id'       => $user->centro_id,
            ]
        );

        $this->enviado        = true;
        $this->modoCorreccion = false;
        $this->guardarEnCache($this->mesaActiva);

        $msg = $accion === 'correccion_post_envio'
            ? 'Corrección de mesa ' . $this->mesaActiva . ' guardada correctamente.'
            : '¡Acta de mesa ' . $this->mesaActiva . ' enviada exitosamente!';

        session()->flash('enviado', $msg);
    }

    // ── Enviar todas las mesas a la vez ──────────────────────────────────────

    public function enviarTodo(): void
    {
        // Guardar estado de la mesa activa en caché antes de procesar
        $this->guardarEnCache($this->mesaActiva);

        $user = Auth::user();
        foreach ($this->mesasUsuario as $mesaNum) {
            // Obtener datos: desde caché si fue visitada, si no cargar de DB
            if (isset($this->mesaCache[$mesaNum])) {
                $data = $this->mesaCache[$mesaNum];
            } else {
                $savedActiva      = $this->mesaActiva;
                $this->mesaActiva = $mesaNum;
                $this->cargarDatosMesa();
                $data             = $this->mesaCache[$mesaNum];
                $this->mesaActiva = $savedActiva;
                $this->cargarDesdeCache($savedActiva);
            }

            $accion = ($data['enviado'] ?? false) ? 'correccion_post_envio' : 'enviar_acta';

            foreach ($data['votos'] as $candidateId => $count) {
                $existing = TableResult::where('user_id', $user->id)
                    ->where('candidate_id', (int) $candidateId)
                    ->where('mesa_numero', $mesaNum)
                    ->first();

                if ($accion === 'correccion_post_envio' && $existing && $existing->votos !== (int) $count) {
                    VoteAuditLog::registrar(
                        tableResult: $existing,
                        campo: 'votos',
                        anterior: $existing->votos,
                        nuevo: (int) $count,
                        accion: $accion,
                    );
                }

                TableResult::updateOrCreate(
                    ['user_id' => $user->id, 'candidate_id' => (int) $candidateId, 'mesa_numero' => $mesaNum],
                    [
                        'votos'       => (int) $count,
                        'numero_mesa' => implode(', ', $this->mesasUsuario),
                        'centro_id'   => $user->centro_id,
                        'enviado'     => true,
                        'enviado_at'  => now(),
                        'ip_envio'    => request()->ip(),
                    ]
                );
            }

            MesaSummary::updateOrCreate(
                ['user_id' => $user->id, 'mesa_numero' => $mesaNum],
                [
                    'votos_blanco'    => $data['votoBlanco'],
                    'votos_nulos'     => $data['votosNulos'],
                    'votos_totales'   => $data['votosTotales'],
                    'votos_esperados' => $data['votosEsperados'] ?? 0,
                    'notas'           => $data['notas'],
                    'centro_id'       => $user->centro_id,
                ]
            );

            $this->mesaCache[$mesaNum]['enviado'] = true;
        }

        $this->enviado        = true;
        $this->modoCorreccion = false;

        $msg = count($this->mesasUsuario) > 1
            ? '¡Actas de todas las mesas (' . implode(', ', $this->mesasUsuario) . ') enviadas exitosamente!'
            : '¡Acta de mesa ' . $this->mesaActiva . ' enviada exitosamente!';

        session()->flash('enviado', $msg);
    }

    // ── Normalización de tipos ──────────────────────────────────────────────

    private function normalize(): void
    {
        $this->votoBlanco   = (int) $this->votoBlanco;
        $this->votosNulos   = (int) $this->votosNulos;
        $this->votosTotales = (int) $this->votosTotales;
        $this->votos        = array_map(fn($v) => max(0, (int) $v), $this->votos);
    }

    public function render(): \Illuminate\View\View
    {
        // Vista limpia si el testigo no tiene mesas asignadas
        if ($this->sinMesas) {
            return view('livewire.testigo.dashboard', [
                'candidates'             => collect(),
                'sumaFormulario'         => 0,
                'descuadre'              => null,
                'totales'                => 0,
                'bloqueado'              => false,
                'mesas'                  => [],
                'enviados'               => [],
                'descuadreParticipacion' => null,
            ])->layout('components.layouts.app');
        }

        $candidates = Candidate::activos()->get();

        // Sincronizar votos con candidatos actuales (por si se añadió alguno después del mount)
        foreach ($candidates as $c) {
            $key = (string) $c->id;
            if (! isset($this->votos[$key])) {
                $this->votos[$key] = 0;
            }
        }

        $sumaFormulario = array_sum($this->votos) + $this->votoBlanco + $this->votosNulos;
        $totales        = (int) $this->votosTotales;
        $descuadre      = $totales > 0 ? $totales - $sumaFormulario : null;
        $bloqueado      = $this->enviado && ! $this->modoCorreccion;

        $descuadreParticipacion = ($this->votosEsperados > 0 && $totales > 0)
            ? $this->votosEsperados - $totales
            : null;

        $user     = Auth::user();
        $mesas    = $this->mesasUsuario;
        $enviados = [];
        foreach ($mesas as $m) {
            $enviados[$m] = $user->tableResults()
                ->where('mesa_numero', $m)
                ->where('enviado', true)
                ->exists();
        }

        return view('livewire.testigo.dashboard', compact(
            'candidates', 'sumaFormulario', 'descuadre', 'totales', 'bloqueado', 'mesas', 'enviados',
            'descuadreParticipacion',
        ))->layout('components.layouts.app');
    }
}
