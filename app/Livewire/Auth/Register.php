<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class Register extends Component
{
    public int $step = 1;
    public int $totalSteps = 6;

    public $name = '';
    public $cedula = '';
    public $telefono = '';
    public array $mesas = [''];
    public $password = '';
    public $password_confirmation = '';

    protected $messages = [
        'cedula.required'                => 'La cédula es obligatoria.',
        'cedula.unique'                  => 'Esta cédula ya está registrada en el sistema.',
        'cedula.numeric'                 => 'La cédula sólo debe contener números.',
        'name.required'                  => 'El nombre completo es obligatorio.',
        'name.min'                       => 'El nombre debe tener al menos 3 caracteres.',
        'telefono.required'              => 'El teléfono de contacto es obligatorio.',
        'mesas.0.required'               => 'Debes indicar al menos una mesa.',
        'mesas.0.numeric'                => 'El número de mesa sólo debe contener números.',
        'mesas.*.numeric'                => 'El número de mesa sólo debe contener números.',
        'password.required'              => 'La contraseña es obligatoria.',
        'password.min'                   => 'La contraseña debe tener al menos 6 caracteres.',
        'password.confirmed'             => 'Las contraseñas no coinciden. Verifíquelas.',
        'password_confirmation.required' => 'Confirme su contraseña.',
    ];

    public function agregarMesa(): void
    {
        $this->mesas[] = '';
    }

    public function quitarMesa(int $index): void
    {
        if ($index > 0 && isset($this->mesas[$index])) {
            array_splice($this->mesas, $index, 1);
            $this->mesas = array_values($this->mesas);
        }
    }

    public function siguiente(): void
    {
        $rules = match ($this->step) {
            1 => ['name'     => 'required|min:3'],
            2 => ['cedula'   => 'required|numeric|unique:users,cedula'],
            3 => ['telefono' => 'required'],
            4 => [
                'mesas.0' => 'required|numeric',
                'mesas.*' => 'nullable|numeric',
            ],
            5 => ['password' => 'required|min:6'],
            default => [],
        };

        $this->validate($rules);
        $this->step++;
    }

    public function anterior(): void
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function registrar()
    {
        $this->validate([
            'cedula'                => 'required|numeric|unique:users,cedula',
            'name'                  => 'required|min:3',
            'telefono'              => 'required',
            'mesas.0'               => 'required|numeric',
            'mesas.*'               => 'nullable|numeric',
            'password'              => 'required|min:6|confirmed',
            'password_confirmation'  => 'required',
        ]);

        $mesasFiltradas = array_values(
            array_filter($this->mesas, fn ($m) => trim((string) $m) !== '')
        );

        User::create([
            'cedula'      => $this->cedula,
            'name'        => $this->name,
            'telefono'    => $this->telefono,
            'numero_mesa' => $mesasFiltradas,
            'password'    => Hash::make($this->password),
            'activo'      => true,
        ]);

        session()->flash('registro_exitoso', '¡Registro exitoso! Ya puedes iniciar sesión con tu cédula y contraseña.');
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.auth.register')
            ->layout('components.layouts.app');
    }
}
