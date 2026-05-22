<div class="min-h-screen bg-gray-100">

    {{-- BARRA SUPERIOR --}}
    <header class="bg-aso-blue shadow-md">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-3 sm:py-4 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <a href="{{ route('admin.dashboard') }}" class="bg-white/20 hover:bg-white/30 rounded-lg p-1.5 sm:p-2 flex-shrink-0 transition">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-white leading-tight truncate">Asignaci&oacute;n de Mesas</h1>
                    <p class="text-blue-200 text-xs hidden sm:block">Gestiona qu&eacute; testigo cubre cada mesa por d&iacute;a</p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white text-sm font-medium px-2 sm:px-3 py-2 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span class="hidden sm:inline">Testigos</span>
                </a>
                <div class="hidden sm:inline-flex items-center gap-2 bg-white/10 text-white text-sm font-semibold px-3 py-2 rounded-lg max-w-[220px]">
                    <svg class="w-4 h-4 text-blue-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="truncate" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-1 sm:gap-2 bg-white/10 hover:bg-white/20 text-white text-sm font-medium px-2 sm:px-4 py-2 rounded-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="hidden sm:inline">Cerrar sesi&oacute;n</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-8 space-y-5">

        {{-- FILTROS --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row gap-3 sm:items-end">
                {{-- Fecha --}}
                <div class="flex-1 min-w-0">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Fecha</label>
                    <input type="date" wire:model.live="fecha"
                        class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue">
                </div>

                {{-- Ciudad --}}
                <div class="flex-1 min-w-0">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Ciudad</label>
                    <select wire:model.live="ciudad"
                        class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue">
                        <option value="">— Todas las ciudades —</option>
                        @foreach($ciudades as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- LISTA DE TESTIGOS --}}
        @forelse($testigos as $testigo)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Cabecera testigo --}}
            <div class="px-4 sm:px-5 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="font-bold text-gray-900 truncate">{{ $testigo->name }} {{ $testigo->apellidos }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ $testigo->ciudad ?? '—' }}
                        @if($testigo->cedula)
                            &middot; C.C. {{ $testigo->cedula }}
                        @endif
                    </p>
                </div>
                <span class="{{ $testigo->activo ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }} text-xs font-bold px-2 py-0.5 rounded-full flex-shrink-0">
                    {{ $testigo->activo ? 'Activo' : 'Inactivo' }}
                </span>
            </div>

            <div class="px-4 sm:px-5 py-4 space-y-3">
                {{-- Mesas asignadas para la fecha --}}
                @if($testigo->mesaAsignaciones->isNotEmpty())
                <div class="flex flex-wrap gap-2">
                    @foreach($testigo->mesaAsignaciones as $asignacion)
                    <span class="inline-flex items-center gap-1.5 bg-blue-50 border border-blue-200 text-blue-700 text-sm font-bold px-3 py-1.5 rounded-xl">
                        <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Mesa {{ $asignacion->numero_mesa }}
                        <button wire:click="desasignar({{ $asignacion->id }})"
                            wire:confirm="¿Quitar la mesa {{ $asignacion->numero_mesa }} a este testigo el {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}?"
                            class="ml-0.5 text-blue-400 hover:text-red-500 transition"
                            title="Quitar asignación">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </span>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-gray-400 italic">Sin mesas asignadas para esta fecha.</p>
                @endif

                {{-- Formulario para añadir mesa --}}
                <div class="flex items-center gap-2">
                    <input type="text"
                        wire:model="nuevaMesa.{{ $testigo->id }}"
                        wire:keydown.enter="asignar({{ $testigo->id }})"
                        maxlength="20"
                        placeholder="Nº mesa"
                        class="w-28 border border-gray-300 rounded-xl px-3 py-2 text-sm text-center font-bold focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('mesa_'.$testigo->id) border-red-400 @enderror">
                    <button wire:click="asignar({{ $testigo->id }})"
                        class="flex items-center gap-1 bg-aso-blue hover:bg-blue-800 text-white text-sm font-semibold px-3 py-2 rounded-xl transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar
                    </button>
                    @error('mesa_'.$testigo->id)
                    <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <p class="text-gray-500 font-medium">No hay testigos registrados{{ $ciudad ? " en $ciudad" : '' }}.</p>
        </div>
        @endforelse

    </main>
</div>
