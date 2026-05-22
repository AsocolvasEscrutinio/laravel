<div>
@if($sinMesas)
<div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="h-2 w-full bg-aso-blue"></div>
        <div class="px-8 py-12 text-center">
            <div class="w-20 h-20 rounded-full bg-amber-50 border-2 border-amber-200 flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-extrabold text-gray-900 mb-3">Sin mesas asignadas</h2>
            <p class="text-gray-500 text-base leading-relaxed mb-8">
                No tiene mesas asignadas, comun&iacute;cate con tu coordinador.
            </p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-aso-blue hover:bg-blue-800 text-white font-bold text-base py-3.5 px-6 rounded-xl transition shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Cerrar sesi&oacute;n
                </button>
            </form>
        </div>
    </div>
</div>
@else
<div class="min-h-screen bg-gray-100">

    {{-- ===== BARRA SUPERIOR ===== --}}
    <header class="bg-aso-blue shadow-md">
        <div class="max-w-2xl mx-auto px-3 sm:px-4 py-3 sm:py-4 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                {{-- Badge(s) de mesa — máx. 3 visibles --}}
                @php $allNavMesas = $mesas; $shownNavMesas = array_slice($allNavMesas, 0, 3); $extraNavMesas = count($allNavMesas) - count($shownNavMesas); @endphp
                @foreach($shownNavMesas as $m)
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/20 text-white font-extrabold text-sm leading-none border-2 border-white/40 flex-shrink-0">
                    {{ $m }}
                </span>
                @endforeach
                @if($extraNavMesas > 0)
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-yellow-400 text-blue-900 font-extrabold text-xs leading-none flex-shrink-0">
                    +{{ $extraNavMesas }}
                </span>
                @endif
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-sm sm:text-base font-extrabold text-white leading-tight truncate">
                            Mesa{{ count($mesas) > 1 ? 's' : '' }}: <span class="text-yellow-300">{{ implode(', ', $mesas) ?: 'Sin asignar' }}</span>
                        </h1>
                        <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-yellow-400 text-blue-900 uppercase tracking-wide">
                            ASOCOLVAS
                        </span>
                    </div>
                    <p class="text-blue-200 text-xs mt-0.5 truncate">{{ auth()->user()->name }}
                        @if(auth()->user()->ciudad)
                            &mdash; {{ ucfirst(auth()->user()->ciudad) }}
                        @endif
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <span class="sm:hidden inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-yellow-400 text-blue-900 uppercase">ASOCOLVAS</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-1 bg-white/10 hover:bg-white/20 text-white text-sm font-medium px-2 sm:px-3 py-1.5 rounded-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="hidden sm:inline">Salir</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-2xl mx-auto px-3 sm:px-4 py-4 sm:py-6 space-y-4 sm:space-y-5">

        @php
        $mesaPalette = [
            ['base'=>'bg-blue-600',   'ring'=>'ring-blue-600',   'light'=>'bg-blue-50 border border-blue-300 text-blue-700 hover:bg-blue-100',   'header'=>'bg-blue-600'],
            ['base'=>'bg-rose-600',   'ring'=>'ring-rose-600',   'light'=>'bg-rose-50 border border-rose-300 text-rose-700 hover:bg-rose-100',   'header'=>'bg-rose-600'],
            ['base'=>'bg-emerald-600','ring'=>'ring-emerald-600','light'=>'bg-emerald-50 border border-emerald-300 text-emerald-700 hover:bg-emerald-100','header'=>'bg-emerald-600'],
            ['base'=>'bg-violet-600', 'ring'=>'ring-violet-600', 'light'=>'bg-violet-50 border border-violet-300 text-violet-700 hover:bg-violet-100', 'header'=>'bg-violet-600'],
            ['base'=>'bg-amber-500',  'ring'=>'ring-amber-500',  'light'=>'bg-amber-50 border border-amber-300 text-amber-700 hover:bg-amber-100',  'header'=>'bg-amber-500'],
            ['base'=>'bg-cyan-600',   'ring'=>'ring-cyan-600',   'light'=>'bg-cyan-50 border border-cyan-300 text-cyan-700 hover:bg-cyan-100',   'header'=>'bg-cyan-600'],
        ];
        // Paleta de la mesa activa (por índice dentro del array de mesas del usuario)
        $mesaActivaIdx = array_search((string)$mesaActiva, array_map('strval', $mesas));
        $palActiva = $mesaPalette[($mesaActivaIdx !== false ? $mesaActivaIdx : 0) % count($mesaPalette)];
        @endphp

        {{-- ====== SELECTOR DE MESA (solo si el testigo tiene más de una) ====== --}}
        @if(count($mesas) > 1)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-3">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2 px-1">Selecciona la mesa a registrar:</p>
            <div class="flex flex-wrap gap-2">
                @foreach($mesas as $m)
                @php
                    $mStr = (string)$m;
                    $estaEnviada = $enviados[$mStr] ?? false;
                    $pal = $mesaPalette[$loop->index % count($mesaPalette)];
                    $btnClass = $mesaActiva === $mStr
                        ? $pal['base'] . ' text-white shadow-md ring-2 ' . $pal['ring'] . ' ring-offset-2'
                        : $pal['light'];
                @endphp
                <button wire:click="seleccionarMesa('{{ $mStr }}')"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-extrabold text-sm transition touch-manipulation {{ $btnClass }}">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full {{ $mesaActiva === $mStr ? 'bg-white/25' : 'bg-current opacity-20' }} text-xs font-black">
                        {{ $m }}
                    </span>
                    Mesa {{ $m }}
                    @if($estaEnviada)
                        <svg class="w-3.5 h-3.5 {{ $mesaActiva === $mStr ? 'text-white' : 'text-green-600' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ====== BANNER DE ESTADO ====== --}}
        @if($enviado && ! $modoCorreccion)
        <div class="p-4 bg-green-50 border-2 border-green-400 rounded-xl">
            <div class="flex items-start gap-3">
                <svg class="w-7 h-7 text-green-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div class="flex-1 min-w-0">
                    <p class="text-green-800 font-extrabold text-base">Acta enviada correctamente</p>
                    <p class="text-green-700 text-sm mt-0.5">Los resultados de esta mesa han sido registrados.</p>
                </div>
            </div>
            <button wire:click="activarCorreccion"
                class="mt-3 w-full sm:w-auto flex items-center justify-center gap-2 px-4 py-2 border-2 border-yellow-500 text-yellow-700 bg-yellow-50 hover:bg-yellow-100 rounded-xl font-bold text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                ¿Hay un error? Corregir datos
            </button>
        </div>
        @endif

        @if($enviado && $modoCorreccion)
        <div class="p-4 bg-yellow-50 border-2 border-yellow-400 rounded-xl flex items-start gap-3">
            <svg class="w-6 h-6 text-yellow-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-extrabold text-yellow-800">Modo de corrección activo</p>
                <p class="text-yellow-700 text-sm mt-0.5">Modifica los valores y pulsa <strong>"Guardar corrección"</strong>. El cambio quedará registrado automáticamente.</p>
            </div>
        </div>
        @endif

        {{-- Mensajes flash --}}
        @if (session('guardado'))
            <div class="flex items-center gap-2 p-3 bg-blue-50 border border-blue-300 rounded-xl text-blue-800 text-sm font-medium">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('guardado') }}
            </div>
        @endif
        @if (session('enviado'))
            <div class="flex items-center gap-2 p-3 bg-green-50 border border-green-300 rounded-xl text-green-800 text-sm font-medium">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('enviado') }}
            </div>
        @endif

                        {{-- ====== SECCIÓN: CANDIDATOS ====== --}}
        <section class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 {{ $palActiva['header'] }} flex items-center justify-between">
                <div>
                    <h2 class="text-white font-extrabold text-sm uppercase tracking-wide">Mesa {{ $mesaActiva }} &mdash; Candidatos</h2>
                    <p class="text-white/70 text-xs mt-0.5">Registra los votos obtenidos en esta mesa</p>
                </div>
                <span class="flex-shrink-0 inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/25 text-white font-black text-xl">
                    {{ $mesaActiva }}
                </span>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($candidates as $candidate)
                <div class="flex items-center px-3 sm:px-4 py-3 gap-2 sm:gap-3">
                    <span class="flex-shrink-0 inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white font-extrabold text-xs sm:text-sm shadow-sm"
                        style="background-color: {{ $candidate->color_partido }}">
                        {{ $candidate->numero_lista }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-gray-900 text-xs sm:text-sm leading-tight">{{ $candidate->nombre }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $candidate->partido }}</p>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button wire:click="decrementar({{ $candidate->id }})"
                            @if($bloqueado) disabled @endif
                            class="w-10 h-10 sm:w-9 sm:h-9 rounded-lg font-bold text-xl flex items-center justify-center transition touch-manipulation
                                {{ $bloqueado ? 'bg-gray-100 text-gray-300 cursor-not-allowed' : 'bg-gray-100 hover:bg-red-100 text-gray-600 hover:text-red-600 active:scale-95' }}">
                            −
                        </button>
                        <input wire:model.live="votos.{{ $candidate->id }}"
                            type="number" min="0" max="9999"
                            @if($bloqueado) disabled @endif
                            class="w-14 text-center text-lg sm:text-xl font-extrabold border-2 rounded-lg py-1 transition appearance-none
                                {{ $bloqueado ? 'bg-gray-50 border-gray-200 text-gray-400 cursor-not-allowed' : 'border-gray-300 focus:border-aso-blue focus:ring-2 focus:ring-blue-200' }}">
                        <button wire:click="incrementar({{ $candidate->id }})"
                            @if($bloqueado) disabled @endif
                            class="w-10 h-10 sm:w-9 sm:h-9 rounded-lg font-bold text-xl flex items-center justify-center transition touch-manipulation
                                {{ $bloqueado ? 'bg-gray-100 text-gray-300 cursor-not-allowed' : 'bg-gray-100 hover:bg-green-100 text-gray-600 hover:text-green-600 active:scale-95' }}">
                            +
                        </button>
                    </div>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-gray-400">No hay candidatos registrados.</div>
                @endforelse
            </div>
        </section>

        {{-- ====== SECCIÓN: VOTOS ESPECIALES ====== --}}
        <section class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 bg-gray-700">
                <h2 class="text-white font-extrabold text-sm uppercase tracking-wide">Votos especiales</h2>
                <p class="text-gray-300 text-xs mt-0.5">Blanco y nulos del tarjetón</p>
            </div>
            <div class="divide-y divide-gray-100">
                {{-- Voto en blanco --}}
                <div class="flex items-center px-3 sm:px-4 py-3 gap-2 sm:gap-3">
                    <div class="flex-shrink-0 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-gray-200 flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 text-sm">Voto en blanco</p>
                        <p class="text-xs text-gray-400">Tarjetón marcado en blanco</p>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button wire:click="decrementarBlanco" @if($bloqueado) disabled @endif
                            class="w-10 h-10 sm:w-9 sm:h-9 rounded-lg font-bold text-xl flex items-center justify-center transition touch-manipulation
                                {{ $bloqueado ? 'bg-gray-100 text-gray-300 cursor-not-allowed' : 'bg-gray-100 hover:bg-red-100 text-gray-600 hover:text-red-600 active:scale-95' }}">−</button>
                        <input wire:model.live="votoBlanco" type="number" min="0" max="9999"
                            @if($bloqueado) disabled @endif
                            class="w-14 text-center text-lg sm:text-xl font-extrabold border-2 rounded-lg py-1 transition appearance-none
                                {{ $bloqueado ? 'bg-gray-50 border-gray-200 text-gray-400 cursor-not-allowed' : 'border-gray-300 focus:border-gray-500 focus:ring-2 focus:ring-gray-200' }}">
                        <button wire:click="incrementarBlanco" @if($bloqueado) disabled @endif
                            class="w-10 h-10 sm:w-9 sm:h-9 rounded-lg font-bold text-xl flex items-center justify-center transition touch-manipulation
                                {{ $bloqueado ? 'bg-gray-100 text-gray-300 cursor-not-allowed' : 'bg-gray-100 hover:bg-green-100 text-gray-600 hover:text-green-600 active:scale-95' }}">+</button>
                    </div>
                </div>
                {{-- Votos nulos --}}
                <div class="flex items-center px-3 sm:px-4 py-3 gap-2 sm:gap-3">
                    <div class="flex-shrink-0 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-red-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 text-sm">Votos nulos</p>
                        <p class="text-xs text-gray-400">Tarjetones anulados</p>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button wire:click="decrementarNulos" @if($bloqueado) disabled @endif
                            class="w-10 h-10 sm:w-9 sm:h-9 rounded-lg font-bold text-xl flex items-center justify-center transition touch-manipulation
                                {{ $bloqueado ? 'bg-gray-100 text-gray-300 cursor-not-allowed' : 'bg-gray-100 hover:bg-red-100 text-gray-600 hover:text-red-600 active:scale-95' }}">−</button>
                        <input wire:model.live="votosNulos" type="number" min="0" max="9999"
                            @if($bloqueado) disabled @endif
                            class="w-14 text-center text-lg sm:text-xl font-extrabold border-2 rounded-lg py-1 transition appearance-none
                                {{ $bloqueado ? 'bg-gray-50 border-gray-200 text-gray-400 cursor-not-allowed' : 'border-gray-300 focus:border-gray-500 focus:ring-2 focus:ring-gray-200' }}">
                        <button wire:click="incrementarNulos" @if($bloqueado) disabled @endif
                            class="w-10 h-10 sm:w-9 sm:h-9 rounded-lg font-bold text-xl flex items-center justify-center transition touch-manipulation
                                {{ $bloqueado ? 'bg-gray-100 text-gray-300 cursor-not-allowed' : 'bg-gray-100 hover:bg-green-100 text-gray-600 hover:text-green-600 active:scale-95' }}">+</button>
                    </div>
                </div>
            </div>
        </section>

        {{-- ====== SECCIÓN: VERIFICACIÓN DEL ACTA ====== --}}
        <section class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 bg-aso-blue border-l-4 border-aso-yellow">
                <h2 class="text-white font-extrabold text-sm uppercase tracking-wide">Verificación del acta</h2>
                <p class="text-blue-200 text-xs mt-0.5">Comprueba que los totales cuadren con el acta física</p>
            </div>
            <div class="px-4 py-5 space-y-4">

                {{-- ── Contador en tiempo real (Alpine, sin round-trip) ── --}}
                <div x-data="{
                        get sumaVivos() {
                            const votos = Object.values($wire.votos).reduce((a, b) => a + (parseInt(b) || 0), 0);
                            return votos + (parseInt($wire.votoBlanco) || 0) + (parseInt($wire.votosNulos) || 0);
                        },
                        get actaViva() { return parseInt($wire.votosTotales) || 0; },
                        get diffViva() { return this.actaViva - this.sumaVivos; }
                    }"
                    class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-200">
                    <div>
                        <p class="text-sm font-semibold text-gray-700">Total calculado en el formulario</p>
                        <p class="text-xs text-gray-400">Candidatos + blancos + nulos <span class="text-blue-500">(en tiempo real)</span></p>
                    </div>
                    <span x-text="sumaVivos" class="text-2xl sm:text-3xl font-extrabold text-gray-900"></span>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Total votos del acta física
                        <span class="text-red-500">*</span>
                        <span class="ml-1 text-xs font-normal text-gray-400">(escribe el número que aparece impreso en el acta)</span>
                    </label>
                    <input wire:model.live="votosTotales"
                        type="number" min="0" max="99999"
                        @if($bloqueado) disabled @endif
                        placeholder="Ej: 350"
                        class="block w-full text-2xl font-extrabold text-center border-2 rounded-xl px-4 py-3 transition appearance-none
                            {{ $bloqueado ? 'bg-gray-50 border-gray-200 text-gray-400 cursor-not-allowed' : 'border-yellow-400 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200' }}">
                    @error('votosTotales')
                        <p class="mt-1 text-sm text-red-600 font-medium">⚠ {{ $message }}</p>
                    @enderror
                </div>

                {{-- Descuadre interno (votos del acta vs suma del formulario) --}}
                @if($totales > 0)
                    @if($descuadre === 0)
                        <div class="flex items-center gap-3 p-4 bg-green-50 border-2 border-green-400 rounded-xl">
                            <svg class="w-7 h-7 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-extrabold text-green-800">El acta cuadra perfectamente</p>
                                <p class="text-sm text-green-700">El total del formulario coincide con el acta física.</p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-start gap-3 p-4 bg-red-50 border-2 border-red-400 rounded-xl">
                            <svg class="w-7 h-7 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-extrabold text-red-800">DESCUADRE DETECTADO</p>
                                <p class="text-sm text-red-700 mt-0.5">
                                    El acta física tiene <strong>{{ $totales }}</strong> votos pero el formulario suma <strong>{{ $sumaFormulario }}</strong>.
                                </p>
                                <p class="text-sm font-bold text-red-800 mt-1">
                                    Diferencia:
                                    @if($descuadre > 0) +{{ $descuadre }} votos de más
                                    @else {{ $descuadre }} votos de menos
                                    @endif
                                </p>
                                <p class="text-xs text-red-600 mt-1">Revisa los datos. Puedes enviar igualmente si el descuadre es intencional.</p>
                            </div>
                        </div>
                    @endif
                @else
                    <p class="text-xs text-gray-400 text-center italic">Introduce el total del acta física para verificar si hay descuadres.</p>
                @endif



            </div>
        </section>

        {{-- ====== SECCIÓN: NOTAS / HALLAZGOS (opcional, para el jurado) ====== --}}
        <section class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 bg-gray-100 border-b border-gray-200 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <div>
                    <h2 class="font-extrabold text-gray-800 text-sm uppercase tracking-wide">Notas / Hallazgos <span class="font-normal text-gray-400 text-xs normal-case">(opcional — para el jurado)</span></h2>
                    <p class="text-xs text-gray-400 mt-0.5">Anota cualquier irregularidad o novedad ocurrida en la mesa.</p>
                </div>
            </div>
            <div class="px-4 py-4">
                @if($bloqueado && $notas)
                    <div class="p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 whitespace-pre-wrap">{{ $notas }}</div>
                @elseif($bloqueado && ! $notas)
                    <p class="text-sm text-gray-400 italic text-center py-2">Sin notas registradas.</p>
                @else
                    <textarea wire:model.blur="notas"
                        rows="3"
                        maxlength="1000"
                        placeholder="Ej: Se encontró un tarjetón con la firma del jurado. Se levantó acta de protesta a las 15:30h..."
                        class="block w-full border-2 border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700 focus:border-aso-blue focus:ring-2 focus:ring-blue-200 transition resize-none"></textarea>
                    <p class="text-xs text-gray-400 mt-1 text-right">{{ strlen($notas) }}/1000 caracteres</p>
                @endif
                @error('notas')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- ====== BOTONES DE ACCIÓN ====== --}}
        <div class="pb-6 space-y-3">
            @if(! $enviado)
                <div class="flex flex-col sm:flex-row gap-3">
                    <button wire:click="guardar" wire:loading.attr="disabled"
                        class="flex-1 py-4 sm:py-3 px-4 border-2 border-aso-blue text-aso-blue rounded-xl font-bold hover:bg-blue-50 transition text-base touch-manipulation flex items-center justify-center gap-2">
                        <svg wire:loading wire:target="guardar" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        Guardar borrador
                    </button>
                    <button wire:click="enviar" wire:loading.attr="disabled"
                        wire:confirm="¿Estás seguro de enviar el acta de la Mesa {{ $mesaActiva }}? Podrás corregirla más tarde."
                        class="flex-1 py-4 sm:py-3 px-4 bg-aso-blue text-white rounded-xl font-bold hover:opacity-90 transition text-base touch-manipulation flex items-center justify-center gap-2">
                        <svg wire:loading wire:target="enviar" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        Enviar acta Mesa {{ $mesaActiva }}
                    </button>
                </div>
            @elseif($modoCorreccion)
                <div class="flex flex-col sm:flex-row gap-3">
                    <button wire:click="cancelarCorreccion"
                        class="flex-1 py-4 sm:py-3 px-4 border-2 border-gray-400 text-gray-600 rounded-xl font-bold hover:bg-gray-50 transition text-base touch-manipulation">
                        Cancelar corrección
                    </button>
                    <button wire:click="enviar" wire:loading.attr="disabled"
                        wire:confirm="¿Confirmas la corrección? Se guardará como la versión válida del acta."
                        class="flex-1 py-4 sm:py-3 px-4 bg-yellow-500 text-white rounded-xl font-bold hover:opacity-90 transition text-base touch-manipulation flex items-center justify-center gap-2">
                        <svg wire:loading wire:target="enviar" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        Guardar corrección
                    </button>
                </div>
            @endif
        </div>

    </main>
</div>
@endif
</div>
