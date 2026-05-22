<?php

namespace App\Exports;

use App\Exports\Sheets\DetalleSheet;
use App\Exports\Sheets\ResumenSheet;
use App\Models\Candidate;
use App\Models\User;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ResultadosExport implements WithMultipleSheets
{
    private $candidates;
    private $testigos;

    public function __construct()
    {
        $this->candidates = Candidate::where('activo', true)->orderBy('orden')->get();

        $this->testigos = User::where('role', 'testigo')
            ->with(['mesaAsignaciones', 'tableResults', 'mesaSummaries', 'adminAsignado'])
            ->orderBy('ciudad')
            ->orderBy('name')
            ->get();
    }

    public function sheets(): array
    {
        return [
            new ResumenSheet($this->candidates, $this->testigos),
            new DetalleSheet($this->candidates, $this->testigos),
        ];
    }
}
