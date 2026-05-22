<div class="bg-white py-8 px-6 shadow-xl border-t-4 border-aso-blue rounded-lg">

    {{-- Encabezado --}}
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-14 h-14 bg-yellow-100 rounded-full mb-3">
            <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-900">Verificación de teléfono</h2>
        <p class="mt-1 text-sm text-gray-600">
            Se ha enviado un código de 6 dígitos
            @if(auth()->user()?->telefono)
                al número <strong>***{{ substr(auth()->user()->telefono, -4) }}</strong>
            @endif
        </p>
    </div>

    {{-- ⚠️ MODO DESARROLLO: muestra el OTP directamente --}}
    @if(config('app.debug') && auth()->user()?->otp_code)
        <div class="mb-5 p-4 bg-yellow-50 border-2 border-yellow-400 rounded-lg text-center">
            <p class="text-xs font-bold text-yellow-700 uppercase tracking-wide mb-1">
                🔧 Modo desarrollo — Código OTP generado:
            </p>
            <p class="text-4xl font-extrabold tracking-[0.5em] text-yellow-900">
                {{ auth()->user()->otp_code }}
            </p>
            <p class="text-xs text-yellow-600 mt-1">
                Este recuadro solo aparece en entorno de desarrollo
            </p>
        </div>
    @endif

    {{-- Mensaje de reenvío exitoso --}}
    @if (session('otp_resent'))
        <div class="mb-4 p-3 bg-green-50 border border-green-300 rounded-md flex items-center gap-2 text-green-800 text-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span>{{ session('otp_resent') }}</span>
        </div>
    @endif

    <form wire:submit.prevent="verify" class="space-y-5">
        <div>
            <label for="otp_code" class="block text-sm font-semibold text-gray-700 text-center mb-1">
                Ingrese el código de 6 dígitos
            </label>
            <input wire:model="otp_code" type="text" id="otp_code"
                maxlength="6" inputmode="numeric" autocomplete="one-time-code"
                class="mt-1 block w-full border-2 border-gray-300 rounded-lg shadow-sm focus:ring-aso-blue focus:border-aso-blue text-center text-3xl font-extrabold tracking-[0.6em] py-4 @error('otp_code') border-red-400 bg-red-50 @enderror"
                placeholder="000000">
            @error('otp_code')
                <p class="mt-2 text-sm text-red-600 text-center font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button type="submit"
                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-aso-blue hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-aso-blue transition duration-150">
                ✓ Verificar y entrar
            </button>
        </div>
    </form>

    <div class="mt-5 pt-4 border-t border-gray-100 space-y-3">
        <div class="text-center">
            <p class="text-sm text-gray-500 mb-1">¿No recibió el código?</p>
            <button wire:click="resend"
                class="text-sm font-semibold text-aso-blue hover:text-blue-800 underline">
                Reenviar código nuevo
            </button>
        </div>
        <div class="text-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs text-gray-400 hover:text-gray-600">
                    Cancelar y cerrar sesión
                </button>
            </form>
        </div>
    </div>
</div>
