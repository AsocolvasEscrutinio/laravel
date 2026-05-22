<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ResultadosExport;
use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function exportXlsx()
    {
        abort_if(Gate::denies('acceder-panel-admin'), 403, 'Acceso no autorizado.');

        $filename = 'resultados_electorales_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new ResultadosExport(), $filename);
    }

    public function exportCsv()
    {
        abort_if(Gate::denies('acceder-panel-admin'), 403, 'Acceso no autorizado.');

        $candidates = Candidate::where('activo', true)->orderBy('orden')->get();

        $testigos = User::where('role', 'testigo')
            ->with(['mesaAsignaciones', 'tableResults', 'mesaSummaries', 'adminAsignado'])
            ->orderBy('ciudad')
            ->orderBy('name')
            ->get();

        $filename = 'resultados_electorales_' . now()->format('Ymd_His') . '.csv';

        $callback = function () use ($candidates, $testigos) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM para compatibilidad con Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // ─── TÍTULO ──────────────────────────────────────────────────────
            fputcsv($handle, ['RESULTADOS ELECTORALES - SISTEMA ASOCOLVAS']);
            fputcsv($handle, ['Generado el:', now()->format('d/m/Y H:i:s')]);
            fputcsv($handle, []);

            // ─── SECCIÓN 1: DETALLE POR MESA ─────────────────────────────────
            fputcsv($handle, ['DETALLE POR MESA']);

            $header = ['Mesa', 'Testigo', 'Coordinador', 'Día', 'Estado'];
            foreach ($candidates as $c) {
                $header[] = $c->nombre . ' (' . $c->partido . ' - Lista ' . $c->numero_lista . ')';
            }
            $header[] = 'Votos en Blanco';
            $header[] = 'Votos Nulos';
            $header[] = 'Total Candidatos';
            $header[] = 'Total Acta';

            fputcsv($handle, $header);

            // Acumuladores globales
            $globalByCandidato = [];
            foreach ($candidates as $c) {
                $globalByCandidato[$c->id] = 0;
            }
            $globalBlancos = 0;
            $globalNulos   = 0;

            foreach ($testigos as $testigo) {
                $mesas = $testigo->mesaAsignaciones->groupBy('numero_mesa');

                if ($mesas->isEmpty()) {
                    continue;
                }

                $resultsByMesa   = $testigo->tableResults->groupBy('mesa_numero');
                $summariesByMesa = $testigo->mesaSummaries->keyBy('mesa_numero');
                $coordName       = $testigo->adminAsignado
                    ? $testigo->adminAsignado->name
                    : 'Sin asignar';

                foreach ($mesas as $mesaNum => $asignaciones) {
                    $dias    = $asignaciones->pluck('dia_semana')->unique()->map('ucfirst')->implode(', ');
                    $results = $resultsByMesa->get((string) $mesaNum, collect());
                    $summary = $summariesByMesa->get((string) $mesaNum);
                    $enviado = $results->where('enviado', true)->isNotEmpty();

                    $row = [
                        $mesaNum,
                        trim($testigo->name . ' ' . ($testigo->apellidos ?? '')),
                        $coordName,
                        $dias ?: '—',
                        $enviado ? 'Enviado' : 'Pendiente',
                    ];

                    $totalCandidatos = 0;
                    foreach ($candidates as $c) {
                        $v = (int) $results->where('candidate_id', $c->id)->sum('votos');
                        $row[]                      = $v;
                        $totalCandidatos           += $v;
                        $globalByCandidato[$c->id] += $v;
                    }

                    $blancos   = $summary ? (int) $summary->votos_blanco  : 0;
                    $nulos     = $summary ? (int) $summary->votos_nulos   : 0;
                    $totalActa = $summary
                        ? (int) $summary->votos_totales
                        : ($totalCandidatos + $blancos + $nulos);

                    $row[] = $blancos;
                    $row[] = $nulos;
                    $row[] = $totalCandidatos;
                    $row[] = $totalActa;

                    $globalBlancos += $blancos;
                    $globalNulos   += $nulos;

                    fputcsv($handle, $row);
                }
            }

            fputcsv($handle, []);

            // ─── SECCIÓN 2: RESUMEN TOTAL ─────────────────────────────────────
            fputcsv($handle, ['RESUMEN TOTAL']);
            fputcsv($handle, ['Candidato', 'Partido', 'Lista', 'Total Votos', '% del Total']);

            $grandTotal = array_sum($globalByCandidato) + $globalBlancos + $globalNulos;

            foreach ($candidates as $c) {
                $total = $globalByCandidato[$c->id];
                $pct   = $grandTotal > 0
                    ? number_format($total / $grandTotal * 100, 2)
                    : '0.00';
                fputcsv($handle, [$c->nombre, $c->partido, $c->numero_lista, $total, $pct . '%']);
            }

            $pctBlancos = $grandTotal > 0
                ? number_format($globalBlancos / $grandTotal * 100, 2)
                : '0.00';
            $pctNulos = $grandTotal > 0
                ? number_format($globalNulos / $grandTotal * 100, 2)
                : '0.00';

            fputcsv($handle, ['VOTOS EN BLANCO', '', '', $globalBlancos, $pctBlancos . '%']);
            fputcsv($handle, ['VOTOS NULOS',     '', '', $globalNulos,   $pctNulos . '%']);
            fputcsv($handle, ['GRAN TOTAL',       '', '', $grandTotal,    '100.00%']);

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
