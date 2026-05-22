<?php

namespace App\Livewire\Admin;

use App\Models\Candidate;
use App\Models\MesaSummary;
use App\Models\TableResult;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public string $filtroDia    = '';
    public string $filtroCiudad = '';
    public string $filtroMesa   = '';

    public function mount(): void
    {
        if (! Auth::check() || ! Auth::user()->isAdmin()) {
            abort(403, 'Acceso no autorizado.');
        }
    }

    public function limpiarFiltros(): void
    {
        $this->filtroDia    = '';
        $this->filtroCiudad = '';
        $this->filtroMesa   = '';
    }

    public function render(): \Illuminate\View\View
    {
        // ── Candidatos con suma de votos ─────────────────────────────────────
        $candidates = Candidate::activos()
            ->withSum('tableResults', 'votos')
            ->get();

        $totalVotos  = (int) $candidates->sum('table_results_sum_votos');
        $totalBlanco = (int) MesaSummary::sum('votos_blanco');
        $totalNulos  = (int) MesaSummary::sum('votos_nulos');

        // ── Mesas con filtros opcionales ─────────────────────────────────────
        $filtroDiaCapture = $this->filtroDia;
        $mesasQuery = User::where('role', 'testigo')
            ->with([
                'tableResults.candidate',
                'mesaSummaries',
                'mesaAsignaciones' => function ($q) use ($filtroDiaCapture) {
                    if ($filtroDiaCapture) {
                        $q->where('dia_semana', $filtroDiaCapture);
                    }
                },
            ]);

        if ($this->filtroCiudad) {
            $mesasQuery->where('ciudad', $this->filtroCiudad);
        }

        if ($this->filtroDia) {
            $mesasQuery->whereHas('mesaAsignaciones', fn($q) => $q->where('dia_semana', $this->filtroDia));
        }

        $mesas = $mesasQuery->orderBy('ciudad')->orderBy('name')->get();

        // Filtro por número de mesa (en PHP, sobre la colección ya cargada)
        if ($this->filtroMesa !== '') {
            $mesas = $mesas->filter(fn($u) =>
                collect($u->mesas)->contains(fn($m) => (string)$m === $this->filtroMesa)
            )->values();
        }

        // Carga única: base para totalMesas, mesasEnviadas y resumenCiudad
        $todasLasMesas = User::where('role', 'testigo')
            ->with(['tableResults', 'mesaSummaries', 'mesaAsignaciones'])
            ->get();

        $totalMesas    = $todasLasMesas->sum(fn($u) => count($u->mesas));
        $mesasEnviadas = $todasLasMesas->sum(
            fn($u) => $u->tableResults->where('enviado', true)->pluck('mesa_numero')->filter()->unique()->count()
        );

        // ── Resumen por ciudad ────────────────────────────────────────────────

        $porCiudad = $todasLasMesas->groupBy(fn($u) => ucfirst(strtolower($u->ciudad ?? 'Otra')));

        $resumenCiudad = $porCiudad->map(function ($usuarios, $ciudad) {
            // Mesas individuales enviadas en esta ciudad
            $enviadas = $usuarios->sum(fn($u) =>
                $u->tableResults->where('enviado', true)->pluck('mesa_numero')->unique()->count()
            );
            $totalVotos = $usuarios->sum(fn($u) => $u->tableResults->sum('votos'));
            $blanco     = $usuarios->sum(fn($u) => $u->mesaSummaries->sum('votos_blanco'));
            $nulos      = $usuarios->sum(fn($u) => $u->mesaSummaries->sum('votos_nulos'));
            // Total = número de mesas individuales en esta ciudad
            $total      = $usuarios->sum(fn($u) => count($u->mesas));
            $totalActa  = $usuarios->sum(fn($u) => $u->mesaSummaries->sum('votos_totales'));
            $sumaLocal  = $totalVotos + $blanco + $nulos;
            $descuadre  = $totalActa > 0 ? ($totalActa - $sumaLocal) : null;
            return compact('ciudad', 'enviadas', 'totalVotos', 'blanco', 'nulos', 'total', 'totalActa', 'descuadre');
        })->sortKeys();

        // ── Ciudades disponibles para el filtro ──────────────────────────────
        $ciudadesDisponibles = User::where('role', 'testigo')
            ->whereNotNull('ciudad')
            ->where('ciudad', '!=', '')
            ->distinct()
            ->orderBy('ciudad')
            ->pluck('ciudad');


        return view('livewire.admin.dashboard', compact(
            'candidates',
            'mesas',
            'totalMesas',
            'mesasEnviadas',
            'totalVotos',
            'totalBlanco',
            'totalNulos',
            'resumenCiudad',
            'ciudadesDisponibles',
        ))->layout('components.layouts.admin');
    }
}

