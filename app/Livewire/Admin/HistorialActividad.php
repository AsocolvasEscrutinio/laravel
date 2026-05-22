<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class HistorialActividad extends Component
{
    use WithPagination;

    public function mount(): void
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Acceso no autorizado.');
        }
    }

    public function render(): View
    {
        $logs = AuditLog::with('admin')
            ->orderByDesc('created_at')
            ->paginate(30);

        return view('livewire.admin.historial-actividad', compact('logs'))
            ->layout('components.layouts.admin');
    }
}
