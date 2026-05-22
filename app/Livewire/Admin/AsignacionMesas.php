<?php

namespace App\Livewire\Admin;

use App\Models\MesaAsignacion;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Component;

class AsignacionMesas extends Component
{
    public string $fecha;
    public string $ciudad = '';

    /** mesa_number being added for each testigo: userId => mesaNumero */
    public array $nuevaMesa = [];

    public function mount(): void
    {
        Gate::authorize('acceder-panel-admin');
        $this->fecha = today()->format('Y-m-d');
    }

    public function asignar(int $userId): void
    {
        Gate::authorize('acceder-panel-admin');

        $mesa = trim($this->nuevaMesa[$userId] ?? '');
        if ($mesa === '') {
            $this->addError("mesa_{$userId}", 'Escribe el número de mesa.');
            return;
        }

        $user = User::findOrFail($userId);

        // Verificar que no esté ya asignada a otro testigo ese día en esa ciudad
        $ocupada = MesaAsignacion::where('numero_mesa', $mesa)
            ->where('ciudad', $user->ciudad)
            ->where('fecha', $this->fecha)
            ->where('user_id', '!=', $userId)
            ->exists();

        if ($ocupada) {
            $this->addError("mesa_{$userId}", "La mesa {$mesa} ya está asignada a otro testigo ese día.");
            return;
        }

        MesaAsignacion::firstOrCreate(
            [
                'user_id'     => $userId,
                'numero_mesa' => $mesa,
                'ciudad'      => $user->ciudad,
                'fecha'       => $this->fecha,
            ],
            ['created_by' => auth()->id()]
        );

        $this->nuevaMesa[$userId] = '';
        $this->resetErrorBag("mesa_{$userId}");
    }

    public function desasignar(int $id): void
    {
        Gate::authorize('acceder-panel-admin');
        MesaAsignacion::find($id)?->delete();
    }

    public function render(): View
    {
        $testigos = User::where('role', 'testigo')
            ->when($this->ciudad, fn($q) => $q->where('ciudad', $this->ciudad))
            ->with(['mesaAsignaciones' => fn($q) => $q->whereDate('fecha', $this->fecha)])
            ->orderBy('ciudad')
            ->orderBy('name')
            ->get();

        $ciudades = User::where('role', 'testigo')
            ->whereNotNull('ciudad')
            ->where('ciudad', '!=', '')
            ->distinct()
            ->orderBy('ciudad')
            ->pluck('ciudad');

        return view('livewire.admin.asignacion-mesas', compact('testigos', 'ciudades'))
            ->layout('components.layouts.admin');
    }
}
