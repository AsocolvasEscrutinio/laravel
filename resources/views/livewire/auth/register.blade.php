<div class="bg-white py-8 px-6 shadow-xl border-t-4 border-aso-yellow rounded-xl">

    {{-- Encabezado --}}
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-extrabold text-aso-blue">Registro de Testigo</h2>
        <p class="mt-1 text-sm text-gray-500">Paso {{ $step }} de {{ $totalSteps }}</p>
    </div>

    {{-- Barra de progreso --}}
    <div class="mb-8">
        <div class="flex justify-between mb-1">
            @for ($i = 1; $i <= $totalSteps; $i++)
                <div class="flex-1 {{ $i < $totalSteps ? 'mr-1' : '' }}">
                    <div class="h-2 rounded-full {{ $i <= $step ? 'bg-aso-blue' : 'bg-gray-200' }} transition-all duration-300"></div>
                </div>
            @endfor
        </div>
        <p class="text-xs text-gray-400 text-right mt-1">{{ round(($step / $totalSteps) * 100) }}% completado</p>
    </div>

    {{-- ========== PASO 1: Nombre ========== --}}
    @if($step === 1)
    <div>
        <div class="mb-5 text-center">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-aso-blue text-white font-extrabold text-lg mb-2">1</span>
            <h3 class="text-xl font-bold text-gray-800">¿Cómo te llamas?</h3>
            <p class="text-sm text-gray-500 mt-1">Escribe tu nombre y apellidos completos</p>
        </div>
        <input wire:model="name" type="text" id="name" autocomplete="name"
            placeholder="Ej: Juan Carlos Pérez Gómez"
            autofocus
            class="block w-full text-lg border-2 border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-aso-blue focus:border-aso-blue transition @error('name') border-red-400 bg-red-50 @enderror">
        @error('name')
            <p class="mt-2 text-sm text-red-600 flex items-center gap-1 font-medium">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
        @enderror
        <div class="mt-6 flex justify-end">
            <button wire:click="siguiente" type="button"
                class="w-full flex items-center justify-center gap-2 bg-aso-blue hover:bg-blue-800 text-white font-bold text-lg py-3 rounded-xl transition">
                Siguiente
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
    @endif

    {{-- ========== PASO 2: Cédula ========== --}}
    @if($step === 2)
    <div>
        <div class="mb-5 text-center">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-aso-blue text-white font-extrabold text-lg mb-2">2</span>
            <h3 class="text-xl font-bold text-gray-800">¿Cuál es tu número de cédula?</h3>
            <p class="text-sm text-gray-500 mt-1">Este número será tu <strong>usuario</strong> para iniciar sesión</p>
        </div>
        <input wire:model="cedula" type="number" id="cedula" autocomplete="off"
            placeholder="Ej: 1234567890"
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

    {{-- ========== PASO 3: Teléfono ========== --}}
    @if($step === 3)
    <div>
        <div class="mb-5 text-center">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-aso-blue text-white font-extrabold text-lg mb-2">3</span>
            <h3 class="text-xl font-bold text-gray-800">¿Cuál es tu teléfono?</h3>
            <p class="text-sm text-gray-500 mt-1">Número de celular para contactarte</p>
        </div>
        <input wire:model="telefono" type="tel" id="telefono" autocomplete="tel"
            placeholder="Ej: 3001234567"
            autofocus
            class="block w-full text-lg border-2 border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-aso-blue focus:border-aso-blue transition @error('telefono') border-red-400 bg-red-50 @enderror">
        @error('telefono')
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

    {{-- ========== PASO 4: Número(s) de mesa ========== --}}
    @if($step === 4)
    <div>
        <div class="mb-5 text-center">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-aso-blue text-white font-extrabold text-lg mb-2">4</span>
            <h3 class="text-xl font-bold text-gray-800">¿A qué mesa(s) estás asignado?</h3>
            <p class="text-sm text-gray-500 mt-1">Indica el número de tu mesa. Si tienes más de una, puedes añadirlas.</p>
        </div>

        <div class="space-y-3">
            @foreach($mesas as $i => $mesa)
            <div class="flex items-start gap-2">
                <div class="flex-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        @if($i === 0)
                            Mesa principal <span class="text-red-500">*</span>
                            <span class="text-xs font-normal text-gray-400">(obligatoria)</span>
                        @else
                            Mesa {{ $i + 1 }}
                            <span class="text-xs font-normal text-gray-400">(opcional)</span>
                        @endif
                    </label>
                    <input wire:model="mesas.{{ $i }}" type="number"
                        placeholder="Ej: {{ $i + 1 }}"
                        {{ $i === 0 ? 'autofocus' : '' }}
                        class="block w-full text-lg border-2 rounded-xl px-4 py-3 focus:ring-2 focus:ring-aso-blue focus:border-aso-blue transition
                            {{ $i === 0 ? '@error(\'mesas.0\') border-red-400 bg-red-50 @enderror border-gray-300' : 'border-gray-200' }}">
                    @if($i === 0)
                        @error('mesas.0')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1 font-medium">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    @else
                        @error("mesas.$i")
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1 font-medium">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    @endif
                </div>
                @if($i > 0)
                <button wire:click="quitarMesa({{ $i }})" type="button"
                    class="mt-7 flex-shrink-0 w-10 h-10 rounded-xl bg-red-50 hover:bg-red-100 text-red-500 flex items-center justify-center transition"
                    title="Quitar esta mesa">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                @endif
            </div>
            @endforeach
        </div>

        <button wire:click="agregarMesa" type="button"
            class="mt-4 w-full flex items-center justify-center gap-2 py-3 rounded-xl border-2 border-dashed border-gray-300 hover:border-aso-blue hover:bg-blue-50 text-gray-500 hover:text-aso-blue font-semibold transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Añadir otra mesa
        </button>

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

    {{-- ========== PASO 5: Contraseña ========== --}}
    @if($step === 5)
    <div>
        <div class="mb-5 text-center">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-aso-blue text-white font-extrabold text-lg mb-2">5</span>
            <h3 class="text-xl font-bold text-gray-800">Elige una contraseña</h3>
            <p class="text-sm text-gray-500 mt-1">Mínimo 6 caracteres. <strong>¡Guárdala bien!</strong> La necesitarás para entrar.</p>
        </div>
        <input wire:model="password" type="password" id="password" autocomplete="new-password"
            placeholder="Escribe tu contraseña"
            autofocus
            class="block w-full text-lg border-2 border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-aso-blue focus:border-aso-blue transition @error('password') border-red-400 bg-red-50 @enderror">
        @error('password')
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

    {{-- ========== PASO 6: Confirmar contraseña ========== --}}
    @if($step === 6)
    <form wire:submit.prevent="registrar">
        <div class="mb-5 text-center">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-aso-blue text-white font-extrabold text-lg mb-2">6</span>
            <h3 class="text-xl font-bold text-gray-800">Confirma tu contraseña</h3>
            <p class="text-sm text-gray-500 mt-1">Escribe la misma contraseña otra vez para confirmar</p>
        </div>
        <input wire:model="password_confirmation" type="password" id="password_confirmation"
            autocomplete="new-password"
            placeholder="Repite tu contraseña"
            autofocus
            class="block w-full text-lg border-2 border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-aso-blue focus:border-aso-blue transition @error('password_confirmation') border-red-400 bg-red-50 @enderror @error('password') border-red-400 bg-red-50 @enderror">
        @error('password_confirmation')
            <p class="mt-2 text-sm text-red-600 flex items-center gap-1 font-medium">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
        @enderror
        @error('password')
            <p class="mt-2 text-sm text-red-600 flex items-center gap-1 font-medium">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
        @enderror

        {{-- Resumen de lo que va a registrarse --}}
        <div class="mt-5 bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm space-y-1">
            <p class="font-bold text-gray-700 mb-2">Revisa tus datos antes de registrarte:</p>
            <div class="flex justify-between"><span class="text-gray-500">Nombre:</span><span class="font-semibold text-gray-800">{{ $name }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Cédula:</span><span class="font-semibold text-gray-800">{{ $cedula }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Teléfono:</span><span class="font-semibold text-gray-800">{{ $telefono }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Mesa(s):</span><span class="font-semibold text-gray-800">{{ implode(', ', array_filter($mesas)) }}</span></div>
        </div>

        <div class="mt-6 flex gap-3">
            <button wire:click="anterior" type="button"
                class="flex items-center gap-1 px-5 py-3 rounded-xl border-2 border-gray-300 text-gray-600 font-semibold hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Atrás
            </button>
            <button type="submit"
                class="flex-1 flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold text-lg py-3 rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Registrarme
            </button>
        </div>
    </form>
    @endif

    {{-- Enlace a login --}}
    <div class="mt-6 text-center border-t border-gray-100 pt-4">
        <p class="text-sm text-gray-500">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="font-semibold text-aso-blue hover:underline">Inicia sesión aquí</a>
        </p>
    </div>

</div>
