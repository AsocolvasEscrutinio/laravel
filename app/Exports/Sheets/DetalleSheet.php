<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DetalleSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    private $candidates;
    private $testigos;
    private array $rows      = [];
    private array $estadoMap = []; // [rowNumber => 'Enviado'|'Pendiente']
    private int   $numCols   = 0;

    public function __construct($candidates, $testigos)
    {
        $this->candidates = $candidates;
        $this->testigos   = $testigos;
    }

    public function array(): array
    {
        $this->rows      = [];
        $this->estadoMap = [];

        // Fixed: Mesa, Testigo, Coordinador, Día, Estado = 5 cols
        // Then one col per candidate
        // Then: Blancos, Nulos, Total Candidatos, Total Acta = 4 cols
        $this->numCols = 5 + $this->candidates->count() + 4;

        // ── Header ──────────────────────────────────────────────────────────
        $header = ['Mesa', 'Testigo', 'Coordinador', 'Día', 'Estado'];
        foreach ($this->candidates as $c) {
            $header[] = $c->nombre . ' (' . $c->partido . ' - ' . $c->numero_lista . ')';
        }
        $header[] = 'Votos en Blanco';
        $header[] = 'Votos Nulos';
        $header[] = 'Total Candidatos';
        $header[] = 'Total Acta';
        $this->rows[] = $header;

        // ── Data rows ────────────────────────────────────────────────────────
        $currentRow = 2; // row 1 = header

        foreach ($this->testigos as $testigo) {
            $mesasGrouped = $testigo->mesaAsignaciones->groupBy('numero_mesa');
            if ($mesasGrouped->isEmpty()) {
                continue;
            }

            $resultsByMesa   = $testigo->tableResults->groupBy('mesa_numero');
            $summariesByMesa = $testigo->mesaSummaries->keyBy('mesa_numero');
            $coordName       = $testigo->adminAsignado
                ? $testigo->adminAsignado->name
                : 'Sin asignar';

            // Sort mesas numerically
            $sortedMesaKeys = $mesasGrouped->keys()->sortBy(fn ($m) => (int) $m)->values();

            foreach ($sortedMesaKeys as $mesaNum) {
                $asignaciones = $mesasGrouped->get($mesaNum);
                $dias         = $asignaciones->pluck('dia_semana')->unique()->map('ucfirst')->implode(', ');
                $results      = $resultsByMesa->get((string) $mesaNum, collect());
                $summary      = $summariesByMesa->get((string) $mesaNum);
                $enviado      = $results->where('enviado', true)->isNotEmpty();
                $estado       = $enviado ? 'Enviado' : 'Pendiente';

                $this->estadoMap[$currentRow] = $estado;

                $row = [
                    (int) $mesaNum,
                    trim($testigo->name . ' ' . ($testigo->apellidos ?? '')),
                    $coordName,
                    $dias ?: '—',
                    $estado,
                ];

                $totalCandidatos = 0;
                foreach ($this->candidates as $c) {
                    $v = (int) $results->where('candidate_id', $c->id)->sum('votos');
                    $row[]            = $v;
                    $totalCandidatos += $v;
                }

                $blancos   = $summary ? (int) $summary->votos_blanco  : 0;
                $nulos     = $summary ? (int) $summary->votos_nulos   : 0;
                $totalActa = $summary ? (int) $summary->votos_totales : ($totalCandidatos + $blancos + $nulos);

                $row[] = $blancos;
                $row[] = $nulos;
                $row[] = $totalCandidatos;
                $row[] = $totalActa;

                $this->rows[] = $row;
                $currentRow++;
            }
        }

        // ── SUM placeholder row (will be replaced with formulas in AfterSheet) ─
        $sumRow = ['TOTAL', '', '', '', ''];
        foreach ($this->candidates as $ignored) {
            $sumRow[] = 0;
        }
        $sumRow[] = 0; // Blancos
        $sumRow[] = 0; // Nulos
        $sumRow[] = 0; // Total candidatos
        $sumRow[] = 0; // Total acta
        $this->rows[] = $sumRow;

        return $this->rows;
    }

    public function title(): string
    {
        return 'Detalle por Mesa';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet       = $event->sheet->getDelegate();
                $totalRows   = count($this->rows);
                $lastRow     = $totalRows;
                $lastDataRow = $lastRow - 1; // last actual data row (excluding SUM row)
                $numCols     = $this->numCols;
                $lastColLtr  = Coordinate::stringFromColumnIndex($numCols);

                // ── Header style ──────────────────────────────────────────────
                $sheet->getStyle("A1:{$lastColLtr}1")->applyFromArray([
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
                        'wrapText'   => true,
                    ],
                ]);

                // ── Conditional Estado column coloring ────────────────────────
                foreach ($this->estadoMap as $row => $estado) {
                    $bgColor = $estado === 'Enviado' ? 'FFD4EFDF' : 'FFFCF3CF';
                    $sheet->getStyle("E{$row}")->applyFromArray([
                        'fill' => [
                            'fillType'   => Fill::FILL_SOLID,
                            'startColor' => ['argb' => $bgColor],
                        ],
                        'font' => [
                            'bold'  => true,
                            'color' => ['argb' => $estado === 'Enviado' ? 'FF1E8449' : 'FF9A7D0A'],
                        ],
                    ]);
                }

                // ── Replace SUM row cells with Excel formulas ─────────────────
                // Numeric columns start at column 6 (F) through last column
                $numericStartCol = 6;
                for ($col = $numericStartCol; $col <= $numCols; $col++) {
                    $colLtr = Coordinate::stringFromColumnIndex($col);
                    if ($lastDataRow >= 2) {
                        $sheet->setCellValue(
                            "{$colLtr}{$lastRow}",
                            "=SUM({$colLtr}2:{$colLtr}{$lastDataRow})"
                        );
                    }
                }

                // ── SUM row style ─────────────────────────────────────────────
                $sheet->getStyle("A{$lastRow}:{$lastColLtr}{$lastRow}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFE3F2FD'],
                    ],
                ]);

                // ── Row dimensions ────────────────────────────────────────────
                $sheet->getRowDimension(1)->setRowHeight(40);

                // ── Freeze top row ────────────────────────────────────────────
                $sheet->freezePane('A2');
            },
        ];
    }
}
