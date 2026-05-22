<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ResumenSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    private $candidates;
    private $testigos;
    private array $rows = [];

    public function __construct($candidates, $testigos)
    {
        $this->candidates = $candidates;
        $this->testigos   = $testigos;
    }

    public function array(): array
    {
        $this->rows = [];

        // Header
        $this->rows[] = ['Candidato', 'Partido', 'Lista', 'Total Votos', '% del Total'];

        // Accumulate totals
        $totalByCandidato = [];
        foreach ($this->candidates as $c) {
            $totalByCandidato[$c->id] = 0;
        }
        $totalBlancos = 0;
        $totalNulos   = 0;

        foreach ($this->testigos as $testigo) {
            $mesas = $testigo->mesaAsignaciones->groupBy('numero_mesa');
            if ($mesas->isEmpty()) {
                continue;
            }
            $resultsByMesa   = $testigo->tableResults->groupBy('mesa_numero');
            $summariesByMesa = $testigo->mesaSummaries->keyBy('mesa_numero');

            foreach ($mesas->keys() as $mesaNum) {
                $results = $resultsByMesa->get((string) $mesaNum, collect());
                $summary = $summariesByMesa->get((string) $mesaNum);

                foreach ($this->candidates as $c) {
                    $totalByCandidato[$c->id] += (int) $results->where('candidate_id', $c->id)->sum('votos');
                }
                $totalBlancos += $summary ? (int) $summary->votos_blanco : 0;
                $totalNulos   += $summary ? (int) $summary->votos_nulos  : 0;
            }
        }

        $grandTotal = array_sum($totalByCandidato) + $totalBlancos + $totalNulos;

        foreach ($this->candidates as $c) {
            $total = $totalByCandidato[$c->id];
            $pct   = $grandTotal > 0 ? round($total / $grandTotal * 100, 2) : 0.00;
            $this->rows[] = [$c->nombre, $c->partido, (string) $c->numero_lista, $total, $pct];
        }

        $pctBlancos = $grandTotal > 0 ? round($totalBlancos / $grandTotal * 100, 2) : 0.00;
        $pctNulos   = $grandTotal > 0 ? round($totalNulos   / $grandTotal * 100, 2) : 0.00;

        $this->rows[] = ['Votos en Blanco', '', '', $totalBlancos, $pctBlancos];
        $this->rows[] = ['Votos Nulos',     '', '', $totalNulos,   $pctNulos];
        $this->rows[] = ['GRAN TOTAL',      '', '', $grandTotal,   100.00];

        return $this->rows;
    }

    public function title(): string
    {
        return 'Resumen de Resultados';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet    = $event->sheet->getDelegate();
                $lastRow  = count($this->rows);

                // ── Header row style ──────────────────────────────────────────
                $sheet->getStyle('A1:E1')->applyFromArray([
                    'font' => [
                        'bold'  => true,
                        'color' => ['argb' => 'FFFFFFFF'],
                        'size'  => 11,
                    ],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FF0F3A85'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // ── Bold + blue bg on GRAN TOTAL row ─────────────────────────
                $sheet->getStyle("A{$lastRow}:E{$lastRow}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFE3F2FD'],
                    ],
                ]);

                // ── Percentage number format ──────────────────────────────────
                if ($lastRow > 1) {
                    $sheet->getStyle("E2:E{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('0.00"%"');
                }

                // ── Row height for header ─────────────────────────────────────
                $sheet->getRowDimension(1)->setRowHeight(22);

                // ── Freeze top row ────────────────────────────────────────────
                $sheet->freezePane('A2');
            },
        ];
    }
}
