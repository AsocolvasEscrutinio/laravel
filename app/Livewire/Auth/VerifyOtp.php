<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class VerifyOtp extends Component
{
    public string $otp_code = '';

    public function mount(): void
    {
        if (! Auth::check()) {
            redirect()->route('login');
            return;
        }

        if (Auth::user()->telefono_verificado) {
            redirect()->route('dashboard');
        }
    }

    public function verify(): mixed
    {
        $this->validate([
            'otp_code' => 'required|digits:6',
        ], [
            'otp_code.required' => 'Ingrese el código OTP.',
            'otp_code.digits'   => 'El código debe tener exactamente 6 dígitos.',
        ]);

        $user = Auth::user();

        if ($user->validarOtp($this->otp_code)) {
            $user->activarCuenta();
            return redirect()->route('dashboard');
        }

        $this->addError('otp_code', 'Código OTP inválido o expirado. Solicite uno nuevo.');
        return null;
    }

    public function resend(): void
    {
        $user = Auth::user();
        $user->generarOtp();

        // TODO: En producción, enviar el OTP por SMS usando un proveedor
        // (p. ej. Twilio, AWS SNS, Mensajes Claro Colombia)
        // SmsService::send($user->telefono, "Su código: {$code}");

        session()->flash('otp_resent', 'Se ha generado un nuevo código OTP.');
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.auth.verify-otp')
            ->layout('components.layouts.app');
    }
}
