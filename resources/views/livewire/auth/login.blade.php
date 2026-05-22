<div class="bg-white py-8 px-6 shadow-xl border-t-4 border-aso-yellow rounded-xl">

    {{-- Encabezado --}}
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-extrabold text-aso-blue">Iniciar Sesión</h2>
        <p class="mt-1 text-sm text-gray-500">Sistema de Escrutinio Electoral — Asocolvas</p>
    </div>

    {{-- Barra de progreso (solo pasos 2 y 3) --}}
    @if($step > 1)
    <div class="mb-8">
        <div class="flex gap-1 mb-1">
            <div class="flex-1 h-2 rounded-full bg-aso-blue transition-all duration-300"></div>
            <div class="flex-1 h-2 rounded-full {{ $step >= 3 ? 'bg-aso-blue' : 'bg-gray-200' }} transition-all duration-300"></div>
        </div>
        <p class="text-xs text-gray-400 text-right mt-1">Paso {{ $step - 1 }} de 2</p>
    </div>
    @endif

    {{-- Mensaje de registro exitoso --}}
    @if (session('registro_exitoso'))
        <div class="mb-5 p-4 bg-green-50 border border-green-300 rounded-xl flex items-start gap-3">
            <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <p class="text-sm text-green-800 font-medium">{{ session('registro_exitoso') }}</p>
        </div>
    @endif

    {{-- ========== PASO 1: Elegir rol ========== --}}
    @if($step === 1)
    <div>
        <p class="text-center text-base font-semibold text-gray-600 mb-6">¿Quién eres?</p>

        <div class="space-y-4">
            {{-- Botón Delegado --}}
            <button wire:click="elegirRol('testigo')" type="button"
                class="w-full flex items-center gap-5 p-5 rounded-2xl border-2 border-gray-200 hover:border-aso-blue hover:bg-blue-50 transition group text-left">
                <div class="flex-shrink-0 w-14 h-14 rounded-xl bg-blue-100 group-hover:bg-aso-blue flex items-center justify-center transition">
                    <svg class="w-7 h-7 text-aso-blue group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xl font-extrabold text-gray-900 group-hover:text-aso-blue transition">Testigo</p>
                    <p class="text-sm text-gray-500 mt-0.5">Accede con tu nombre de usuario</p>
                </div>
                <svg class="w-6 h-6 text-gray-300 group-hover:text-aso-blue ml-auto transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            {{-- Botón Administrador --}}
            <button wire:click="elegirRol('admin')" type="button"
                class="w-full flex items-center gap-5 p-5 rounded-2xl border-2 border-gray-200 hover:border-yellow-500 hover:bg-yellow-50 transition group text-left">
                <div class="flex-shrink-0 w-14 h-14 rounded-xl bg-yellow-100 group-hover:bg-yellow-500 flex items-center justify-center transition">
                    <svg class="w-7 h-7 text-yellow-600 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xl font-extrabold text-gray-900 group-hover:text-yellow-700 transition">Coordinador</p>
                    <p class="text-sm text-gray-500 mt-0.5">Accede con tu nombre de usuario</p>
                </div>
                <svg class="w-6 h-6 text-gray-300 group-hover:text-yellow-500 ml-auto transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
    @endif

    {{-- ========== PASO 2: Identificador ========== --}}
    @if($step === 2)
    <div>
        <div class="mb-5 text-center">
            @if($role === 'admin')
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs font-bold mb-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Coordinador
                </span>
                <h3 class="text-xl font-bold text-gray-800">¿Cuál es tu nombre de usuario?</h3>
                <p class="text-sm text-gray-500 mt-1">Escribe tu nombre de usuario</p>
            @else
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100 text-aso-blue text-xs font-bold mb-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Testigo
                </span>
                <h3 class="text-xl font-bold text-gray-800">¿Cuál es tu nombre de usuario?</h3>
                <p class="text-sm text-gray-500 mt-1">Tu nombre de usuario registrado</p>
            @endif
        </div>

        <input wire:model="cedula"
            type="text"
            id="cedula"
            autocomplete="username"
            placeholder="Tu nombre de usuario"
            autofocus
            class="block w-full text-lg border-2 border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-aso-blue focus:border-aso-blue transition @error('cedula') border-red-400 bg-red-50 @enderror">

        @error('cedula')
            <p class="mt-2 text-sm text-red-600 flex items-center gap-1 font-medium">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
        @enderror

        <div class="mt-6 flex gap-3">
            <button wire:click="anterior" type="button"
                class="flex items-center gap-1 px-5 py-3 rounded-xl border-2 border-gray-300 text-gray-600 font-semibold hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Atrás
            </button>
            <button wire:click="siguiente" type="button"
                class="flex-1 flex items-center justify-center gap-2 bg-aso-blue hover:bg-blue-800 text-white font-bold text-lg py-3 rounded-xl transition">
                Siguiente
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
    @endif

    {{-- ========== PASO 3: Contraseña ========== --}}
    @if($step === 3)
    <form wire:submit.prevent="login">
        <div class="mb-5 text-center">
            <h3 class="text-xl font-bold text-gray-800">Introduce tu contraseña</h3>
            <p class="text-sm text-gray-500 mt-1">
                Entrando como: <strong class="text-aso-blue">{{ $cedula }}</strong>
            </p>
        </div>

        <input wire:model="password" type="password" id="password" autocomplete="current-password"
            placeholder="Escribe tu contraseña"
            autofocus
            class="block w-full text-lg border-2 border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-aso-blue focus:border-aso-blue transition @error('password') border-red-400 bg-red-50 @enderror">

        @error('password')
            <p class="mt-2 text-sm text-red-600 flex items-center gap-1 font-medium">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
        @enderror

        @if($errors->has('cedula'))
            <p class="mt-2 text-sm text-red-600 flex items-center gap-1 font-medium">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $errors->first('cedula') }}
            </p>
        @endif

        <div class="mt-6 flex gap-3">
            <button wire:click="anterior" type="button"
                class="flex items-center gap-1 px-5 py-3 rounded-xl border-2 border-gray-300 text-gray-600 font-semibold hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Atrás
            </button>
            <button type="submit"
                class="flex-1 flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold text-lg py-3 rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Entrar
            </button>
        </div>
    </form>
    @endif

    {{-- Registro deshabilitado: solo el administrador puede crear cuentas --}}
    @if($step === 1)
    <div class="mt-4 border-t border-gray-100 pt-5">
        <p class="text-center text-xs text-gray-400 italic">Las cuentas son creadas por el coordinador de Asocolvas.</p>
        </a>
    </div>
    @endif

</div>
