<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class CambiarPassword extends Component
{
    public string $password_nueva = '';

    protected function rules(): array
    {
        return [
            'password_nueva' => ['required', 'string'],
        ];
    }

    protected function messages(): array
    {
        return [
            'password_nueva.required' => 'Ingresa la nueva contraseña.',
        ];
    }

    public function cambiar(): void
    {
        Gate::authorize('acceder-panel-admin');

        $this->validate();

        auth()->user()->update([
            'password' => Hash::make($this->password_nueva),
        ]);

        $this->reset('password_nueva');

        session()->flash('success', 'Contraseña actualizada correctamente.');
    }

    public function render()
    {
        return view('livewire.admin.cambiar-password');
    }
}
