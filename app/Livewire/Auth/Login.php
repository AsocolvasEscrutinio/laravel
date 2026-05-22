<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public int $step = 1;
    public string $role = '';   // 'delegado' | 'admin'
    public $cedula = '';
    public $password = '';

    protected $messages = [
        'cedula.required'   => 'Introduce tu nombre de usuario para continuar.',
        'password.required' => 'La contraseña es obligatoria.',
    ];

    public function elegirRol(string $rol): void
    {
        $this->role = $rol;
        $this->step = 2;
    }

    public function siguiente(): void
    {
        $this->validate(['cedula' => 'required']);
        $this->step = 3;
    }

    public function anterior(): void
    {
        if ($this->step === 3) {
            $this->step = 2;
            $this->reset('password');
        } else {
            $this->step = 1;
            $this->reset('cedula', 'password', 'role');
        }
    }

    public function login(): mixed
    {
        $this->validate([
            'cedula'   => 'required',
            'password' => 'required',
        ]);

        if ($this->role === 'admin') {
            $authenticated = Auth::attempt(['username' => $this->cedula, 'password' => $this->password, 'role' => 'admin']);
        } else {
            $authenticated = Auth::attempt(['username' => $this->cedula, 'password' => $this->password, 'role' => 'testigo']);
        }

        if ($authenticated) {
            session()->regenerate();

            $user = Auth::user();

            // Si es admin, va al panel de control
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            // Si el delegado ya verificó su OTP, ir directo al dashboard
            if ($user->telefono_verificado) {
                return redirect()->route('dashboard');
            }

            // Generar OTP y redirigir a verificación
            $user->generarOtp();
            return redirect()->route('verify-otp');
        }

        // Fallo de autenticación
        $this->addError('cedula', 'Las credenciales ingresadas no son correctas.');
        return null;
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('components.layouts.app');
    }
}