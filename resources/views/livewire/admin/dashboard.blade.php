<div class="min-h-screen bg-gray-100" wire:poll.60s>

    {{-- BARRA SUPERIOR --}}
    <header class="bg-aso-blue shadow-md">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-3 sm:py-4 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <div class="bg-white/20 rounded-lg p-1.5 sm:p-2 flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-white leading-tight truncate">Panel de Administraci&oacute;n</h1>
                    <p class="text-blue-200 text-xs hidden sm:block">Sistema de Escrutinio Electoral</p>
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
                <a href="{{ route('admin.users.admins') }}"
                    class="flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white text-sm font-medium px-2 sm:px-3 py-2 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span class="hidden sm:inline">Coordinadores</span>
                </a>
                <a href="{{ route('admin.historial') }}"
                    class="flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white text-sm font-medium px-2 sm:px-3 py-2 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="hidden sm:inline">Historial</span>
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

    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-8 space-y-5 sm:space-y-8">

        {{-- BOTÓN EXPORTAR --}}
        <div class="flex justify-end">
            <a href="{{ route('admin.export.xlsx') }}"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm px-4 py-2.5 rounded-xl transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Exportar Excel
            </a>
        </div>

        {{-- TARJETAS DE RESUMEN --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">

            {{-- Total mesas --}}
            <div class="bg-blue-600 rounded-2xl shadow-lg p-4 sm:p-5 text-white flex flex-col gap-2">
                <div class="bg-white/20 rounded-xl w-10 h-10 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                    </svg>
                </div>
                <p class="text-4xl sm:text-5xl font-black leading-none tabular-nums">{{ $totalMesas }}</p>
                <p class="text-blue-200 text-xs font-bold uppercase tracking-widest">Total mesas</p>
            </div>

            {{-- Actas enviadas --}}
            <div class="bg-emerald-500 rounded-2xl shadow-lg p-4 sm:p-5 text-white flex flex-col gap-2">
                <div class="bg-white/20 rounded-xl w-10 h-10 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-4xl sm:text-5xl font-black leading-none tabular-nums">
                    {{ $mesasEnviadas }}<span class="text-xl font-bold text-emerald-200">/{{ $totalMesas }}</span>
                </p>
                <p class="text-emerald-100 text-xs font-bold uppercase tracking-widest">Actas enviadas</p>
                @if($totalMesas > 0)
                <div class="w-full bg-emerald-700/50 rounded-full h-2">
                    <div class="bg-white h-2 rounded-full transition-all" style="width: {{ round(($mesasEnviadas / $totalMesas) * 100) }}%"></div>
                </div>
                @endif
            </div>

            {{-- Votos candidatos --}}
            <div class="bg-violet-600 rounded-2xl shadow-lg p-4 sm:p-5 text-white flex flex-col gap-2">
                <div class="bg-white/20 rounded-xl w-10 h-10 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
                <p class="text-4xl sm:text-5xl font-black leading-none tabular-nums">{{ number_format($totalVotos) }}</p>
                <p class="text-violet-200 text-xs font-bold uppercase tracking-widest">Votos candidatos</p>
            </div>

            {{-- En blanco --}}
            <div class="bg-slate-500 rounded-2xl shadow-lg p-4 sm:p-5 text-white flex flex-col gap-2">
                <div class="bg-white/20 rounded-xl w-10 h-10 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p class="text-4xl sm:text-5xl font-black leading-none tabular-nums">{{ number_format($totalBlanco) }}</p>
                <p class="text-slate-200 text-xs font-bold uppercase tracking-widest">En blanco</p>
            </div>

            {{-- Votos nulos --}}
            <div class="col-span-2 sm:col-span-1 bg-rose-600 rounded-2xl shadow-lg p-4 sm:p-5 text-white flex flex-col gap-2">
                <div class="bg-white/20 rounded-xl w-10 h-10 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
                <p class="text-4xl sm:text-5xl font-black leading-none tabular-nums">{{ number_format($totalNulos) }}</p>
                <p class="text-rose-200 text-xs font-bold uppercase tracking-widest">Votos nulos</p>
            </div>

        </div>

        {{-- RESUMEN POR CIUDAD --}}
        @if($resumenCiudad->isNotEmpty())
        <section>
            <div class="flex items-center gap-3 mb-4">
                <div class="flex-shrink-0 w-9 h-9 rounded-full bg-aso-blue flex items-center justify-center shadow">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-xl font-extrabold text-gray-900">Resumen por ciudad</h2>
                    <p class="text-xs sm:text-sm text-gray-500">Totales agrupados por ubicaci&oacute;n del testigo</p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($resumenCiudad as $ciudad => $datos)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-4 py-3 bg-aso-blue">
                        <h3 class="text-white font-extrabold text-base">{{ $ciudad }}</h3>
                        <p class="text-blue-200 text-xs">{{ $datos['total'] }} mesa{{ $datos['total'] !== 1 ? 's' : '' }} &mdash; {{ $datos['enviadas'] }} enviada{{ $datos['enviadas'] !== 1 ? 's' : '' }}</p>
                    </div>
                    <div class="px-4 py-4 grid grid-cols-3 gap-3 text-center">
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase">Candidatos</p>
                            <p class="text-2xl font-extrabold text-gray-900">{{ number_format($datos['totalVotos']) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase">Blanco</p>
                            <p class="text-2xl font-extrabold text-gray-700">{{ number_format($datos['blanco']) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase">Nulos</p>
                            <p class="text-2xl font-extrabold text-red-600">{{ number_format($datos['nulos']) }}</p>
                        </div>
                    </div>
                    {{-- Desfase de votos --}}
                    @if(isset($datos['descuadre']) && $datos['descuadre'] !== null)
                    <div class="px-4 pb-3">
                        @if($datos['descuadre'] === 0)
                        <div class="flex items-center gap-2 bg-green-50 border border-green-200 rounded-lg px-3 py-2">
                            <svg class="w-4 h-4 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span class="text-xs font-bold text-green-700">Desfase de votos: <strong>0 &mdash; Sin inconsistencias</strong></span>
                        </div>
                        @else
                        <div class="flex items-start gap-2 bg-red-50 border border-red-300 rounded-lg px-3 py-2">
                            <svg class="w-4 h-4 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            <div>
                                <p class="text-xs font-extrabold text-red-700">Desfase de votos: {{ number_format(abs($datos['descuadre'])) }}</p>
                                <p class="text-xs text-red-500 mt-0.5">Acta f&iacute;sica: {{ number_format($datos['totalActa']) }} &bull; Formulario: {{ number_format($datos['totalActa'] - $datos['descuadre']) }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                    @if($datos['total'] > 0)
                    <div class="px-4 pb-4">
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                            <span>Progreso de env&iacute;os</span>
                            <span>{{ $datos['enviadas'] }}/{{ $datos['total'] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full transition-all"
                                style="width: {{ $datos['total'] > 0 ? round(($datos['enviadas'] / $datos['total']) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- RECUENTO TOTAL POR CANDIDATO --}}
        <section>
            <div class="flex items-center gap-3 mb-4">
                <div class="flex-shrink-0 w-9 h-9 rounded-full bg-aso-blue flex items-center justify-center text-white font-extrabold text-base shadow">1</div>
                <div class="min-w-0">
                    <h2 class="text-base sm:text-xl font-extrabold text-gray-900 leading-tight">Recuento total &mdash; todos los candidatos</h2>
                    <p class="text-xs sm:text-sm text-gray-500">Suma de votos de <strong>todas las mesas</strong> por candidato</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                @php
                    $maxVotos = $candidates->max('table_results_sum_votos') ?: 1;
                    $sorted   = $candidates->sortByDesc('table_results_sum_votos')->values();
                @endphp

                @forelse($sorted as $index => $candidate)
                @php
                    $votos    = (int)($candidate->table_results_sum_votos ?? 0);
                    $pct      = $totalVotos > 0 ? round(($votos / $totalVotos) * 100, 1) : 0;
                    $barWidth = $maxVotos > 0 ? round(($votos / $maxVotos) * 100) : 0;
                    $isFirst  = $index === 0;
                @endphp
                <div class="px-3 sm:px-6 py-3 sm:py-5 {{ $isFirst ? 'bg-yellow-50 border-b-2 border-yellow-200' : 'border-b border-gray-100' }} last:border-b-0">
                    <div class="flex items-center gap-2 sm:gap-4">
                        <div class="flex-shrink-0 w-7 sm:w-8 text-center">
                            @if($isFirst)
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-yellow-400 text-yellow-900 font-extrabold text-xs">#1</span>
                            @elseif($index === 1)
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-gray-300 text-gray-700 font-extrabold text-xs">#2</span>
                            @elseif($index === 2)
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-600 text-white font-extrabold text-xs">#3</span>
                            @else
                                <span class="text-xs font-bold text-gray-400">{{ $index + 1 }}.</span>
                            @endif
                        </div>
                        <span class="flex-shrink-0 inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-full text-white text-xs sm:text-sm font-extrabold shadow-sm"
                            style="background-color: {{ $candidate->color_partido }}">
                            {{ $candidate->numero_lista }}
                        </span>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-gray-900 text-sm sm:text-base truncate">{{ $candidate->nombre }}</p>
                            <p class="text-xs text-gray-500 hidden sm:block truncate">{{ $candidate->partido }}</p>
                            <div class="mt-1 sm:mt-2 flex items-center gap-2">
                                <div class="flex-1 bg-gray-100 rounded-full h-2 sm:h-3">
                                    <div class="h-2 sm:h-3 rounded-full transition-all"
                                        style="width: {{ $barWidth }}%; background-color: {{ $candidate->color_partido }}"></div>
                                </div>
                                <span class="text-xs text-gray-400 w-8 sm:w-10 text-right">{{ $pct }}%</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0 text-right">
                            <p class="text-xl sm:text-3xl font-extrabold text-gray-900">{{ number_format($votos) }}</p>
                            <p class="text-xs text-gray-400">votos</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="px-6 py-12 text-center text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p class="font-medium">No hay candidatos registrados.</p>
                </div>
                @endforelse
            </div>
        </section>

        {{-- FILTROS (encima del recuento por mesa) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-5">
            <div class="flex items-center gap-2 mb-3">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                </svg>
                <h3 class="font-bold text-gray-800 text-sm">Filtrar mesas</h3>
                @if($filtroDia || $filtroCiudad || $filtroMesa)
                    <button wire:click="limpiarFiltros" class="ml-auto text-xs text-red-500 hover:text-red-700 font-medium flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Limpiar filtros
                    </button>
                @endif
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Ciudad</label>
                    <select wire:model.live="filtroCiudad"
                        class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue">
                        <option value="">Todas las ciudades</option>
                        <option value="bilbao">Bilbao</option>
                        <option value="madrid">Madrid</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Número de mesa</label>
                    <input wire:model.live="filtroMesa" type="text" maxlength="20"
                        placeholder="Ej: 5"
                        class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Día de la semana</label>
                    <div class="flex flex-wrap gap-1.5">
                        <button wire:click="$set('filtroDia', '')" type="button"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold transition {{ !$filtroDia ? 'bg-aso-blue text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            Todos
                        </button>
                        @foreach(['lunes' => 'Lun', 'martes' => 'Mar', 'miercoles' => 'Mié', 'jueves' => 'Jue', 'viernes' => 'Vie', 'sabado' => 'Sáb', 'domingo' => 'Dom'] as $dia => $label)
                        <button wire:click="$set('filtroDia', '{{ $dia }}')" type="button"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold transition {{ $filtroDia === $dia ? 'bg-aso-blue text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- RECUENTO POR MESA --}}
        <section>
            <div class="flex items-center gap-3 mb-4">
                <div class="flex-shrink-0 w-9 h-9 rounded-full bg-aso-blue flex items-center justify-center text-white font-extrabold text-base shadow">2</div>
                <div class="min-w-0">
                    <h2 class="text-base sm:text-xl font-extrabold text-gray-900 leading-tight">Recuento por mesa</h2>
                    <p class="text-xs sm:text-sm text-gray-500">Votos registrados en <strong>cada mesa</strong> individualmente</p>
                </div>
                <div class="ml-auto">
                    <button wire:click="$refresh" title="Actualizar datos"
                        class="flex items-center gap-1.5 text-xs text-gray-500 hover:text-aso-blue font-medium px-3 py-1.5 rounded-lg border border-gray-200 hover:border-aso-blue bg-white transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Actualizar
                    </button>
                </div>
            </div>

            @if($mesas->isEmpty())
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 px-6 py-12 text-center text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/>
                    </svg>
                    <p class="font-medium">No hay mesas que coincidan con los filtros.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($mesas as $mesa)
                    @php
                        $mesaNumeros   = $mesa->mesas; // array de números de mesa asignados
                        $todasEnviadas = collect($mesaNumeros)->every(
                            fn($mn) => $mesa->tableResults->where('mesa_numero', (string)$mn)->where('enviado', true)->isNotEmpty()
                        );
                        $algunaEnviada = collect($mesaNumeros)->some(
                            fn($mn) => $mesa->tableResults->where('mesa_numero', (string)$mn)->where('enviado', true)->isNotEmpty()
                        );
                        $totalTestigo  = $mesa->tableResults->sum('votos');
                        $ultimaMod     = $mesa->tableResults->max('updated_at');
                    @endphp
                    <div class="bg-white rounded-2xl shadow-md border-2 overflow-hidden
                        {{ $todasEnviadas ? 'border-green-400' : ($algunaEnviada ? 'border-amber-400' : 'border-gray-200') }}">

                        {{-- Franja de color según estado --}}
                        <div class="h-3 {{ $todasEnviadas ? 'bg-green-500' : ($algunaEnviada ? 'bg-amber-400' : 'bg-slate-300') }}"></div>

                        {{-- ═══ CABECERA DEL TESTIGO ═══ --}}
                        <div class="px-5 py-5 flex flex-wrap items-start justify-between gap-4 bg-white border-b
                            {{ $todasEnviadas ? 'border-green-100' : ($algunaEnviada ? 'border-amber-100' : 'border-gray-100') }}">

                            {{-- Avatar + info del testigo --}}
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-aso-blue flex items-center justify-center text-white font-black text-xl shadow-md select-none">
                                    {{ strtoupper(mb_substr($mesa->name, 0, 1)) }}{{ $mesa->apellidos ? strtoupper(mb_substr($mesa->apellidos, 0, 1)) : '' }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-extrabold text-gray-900 text-base leading-tight truncate">{{ $mesa->name }}{{ $mesa->apellidos ? ' '.$mesa->apellidos : '' }}</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        @if($mesa->telefono)<span class="font-medium">Tel.&nbsp;{{ $mesa->telefono }}</span>@endif
                                        @if($mesa->ciudad)&nbsp;&bull;&nbsp;<span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-700">{{ ucfirst($mesa->ciudad) }}</span>@endif
                                    </p>
                                    {{-- Mesas asignadas --}}
                                    <div class="mt-3">
                                        @php
                                            $diasLabels = ['lunes'=>'Lunes','martes'=>'Martes','miercoles'=>'Miércoles','jueves'=>'Jueves','viernes'=>'Viernes','sabado'=>'Sábado','domingo'=>'Domingo'];
                                        @endphp
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">
                                            Mesas asignadas
                                            @if($filtroDia)
                                                &mdash; <span class="normal-case text-aso-blue font-bold">{{ $diasLabels[$filtroDia] ?? $filtroDia }}</span>
                                            @endif
                                            <span class="normal-case font-semibold text-gray-500">({{ count($mesaNumeros) }})</span>
                                        </p>
                                        <div class="flex flex-wrap gap-1.5">
                                        @foreach($mesaNumeros as $mn)
                                        @php $mnEnv = $mesa->tableResults->where('mesa_numero', (string)$mn)->where('enviado', true)->isNotEmpty(); @endphp
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-sm font-extrabold shadow-sm
                                            {{ $mnEnv ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-600' }}"
                                            title="Mesa {{ $mn }}{{ $mnEnv ? ' — enviada' : '' }}">
                                            @if($mnEnv)
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                            @else
                                                <span class="inline-block w-2 h-2 rounded-full bg-gray-400"></span>
                                            @endif
                                            {{ $mn }}
                                        </span>
                                        @endforeach
                                        </div>
                                    </div>
                                    @if($ultimaMod)
                                    <p class="text-xs text-gray-400 mt-1.5">&Uacute;lt. modificaci&oacute;n: {{ $ultimaMod->format('d/m/Y H:i') }}</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Totales y estado global --}}
                            <div class="flex-shrink-0 self-center flex flex-col items-center gap-2 text-center">
                                <div class="rounded-2xl px-5 py-3 {{ $todasEnviadas ? 'bg-green-100' : ($algunaEnviada ? 'bg-amber-100' : 'bg-gray-100') }}">
                                    <p class="text-5xl sm:text-6xl font-black leading-none tabular-nums {{ $todasEnviadas ? 'text-green-800' : 'text-gray-900' }}">{{ number_format($totalTestigo) }}</p>
                                    <p class="text-xs font-bold uppercase tracking-widest mt-1 {{ $todasEnviadas ? 'text-green-600' : 'text-gray-500' }}">votos totales</p>
                                </div>
                                @if($todasEnviadas)
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl font-extrabold text-sm bg-green-500 text-white shadow">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        Todas enviadas
                                    </span>
                                @elseif($algunaEnviada)
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl font-extrabold text-sm bg-amber-400 text-amber-900 shadow">
                                        &#9203; Parcialmente enviado
                                    </span>
                                @elseif($mesa->tableResults->isNotEmpty())
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl font-extrabold text-sm bg-amber-400 text-amber-900 shadow">
                                        &#9997; En progreso
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl font-extrabold text-sm bg-gray-200 text-gray-600 shadow">
                                        Sin datos a&uacute;n
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- ═══ SUB-SECCIÓN POR NÚMERO DE MESA ═══ --}}
                        @foreach($mesaNumeros as $mesaNum)
                        @php
                            $mnStr        = (string) $mesaNum;
                            $resultsMesa  = $mesa->tableResults->where('mesa_numero', $mnStr);
                            $summaryMesa  = $mesa->mesaSummaries->where('mesa_numero', $mnStr)->first();
                            $mnEnviada    = $resultsMesa->where('enviado', true)->isNotEmpty();
                            $mnTotalVotos = $resultsMesa->sum('votos');
                            $mnTieneVotos = $resultsMesa->isNotEmpty();
                        @endphp
                        @if($filtroMesa === '' || $mnStr === $filtroMesa)
                        <div class="border-t-2 border-gray-100"
                             wire:key="subsec-{{ $mesa->id }}-{{ $mnStr }}"
                             x-data="{ open: {{ ($mnTieneVotos || $mnEnviada) ? 'true' : 'false' }} }">

                            {{-- Sub-cabecera de la mesa (clic para desplegar/colapsar) --}}
                            <button type="button" @click="open = !open"
                                class="w-full text-left flex items-center justify-between px-5 py-4 border-l-[6px] cursor-pointer select-none transition-all
                                {{ $mnEnviada ? 'bg-green-500 border-l-green-700 hover:bg-green-600' : ($mnTieneVotos ? 'bg-amber-50 border-l-amber-400 hover:bg-amber-100' : 'bg-slate-50 border-l-slate-300 hover:bg-slate-100') }}">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="flex-shrink-0 inline-flex items-center justify-center w-11 h-11 rounded-xl font-black text-lg shadow
                                        {{ $mnEnviada ? 'bg-white text-green-700' : ($mnTieneVotos ? 'bg-amber-400 text-white' : 'bg-white text-slate-500 ring-1 ring-slate-200') }}">
                                        {{ $mesaNum }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-black text-base {{ $mnEnviada ? 'text-white' : 'text-gray-900' }}">Mesa {{ $mesaNum }}</p>
                                        <p class="text-xs truncate {{ $mnEnviada ? 'text-green-100' : 'text-gray-500' }}">{{ $mesa->name }}{{ $mesa->apellidos ? ' '.$mesa->apellidos : '' }}{{ count($mesaNumeros) > 1 ? ' — '.number_format($mnTotalVotos).' votos' : '' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2.5 flex-shrink-0">
                                @if($mnEnviada)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-sm font-extrabold bg-white text-green-700 shadow-sm">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        Enviada
                                    </span>
                                @elseif($mnTieneVotos)
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-extrabold bg-amber-400 text-amber-900 shadow-sm">&#9997; En progreso</span>
                                @else
                                    <span class="text-xs text-slate-400 font-semibold italic">Sin datos</span>
                                @endif
                                    <svg :class="open ? 'rotate-180' : ''"
                                        class="w-5 h-5 {{ $mnEnviada ? 'text-white' : 'text-gray-400' }} flex-shrink-0 transition-transform duration-200"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </button>
                            {{-- Contenido desplegable --}}
                            <div x-show="open">

                            {{-- Tabla de votos por candidato --}}
                            @if($mnTieneVotos)
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="bg-gray-50 border-b border-gray-200">
                                            <th class="px-4 sm:px-6 py-2 text-left text-xs font-bold text-gray-400 uppercase tracking-wide w-10">Lista</th>
                                            <th class="px-4 sm:px-6 py-2 text-left text-xs font-bold text-gray-400 uppercase tracking-wide">Candidato</th>
                                            <th class="px-4 sm:px-6 py-2 text-right text-xs font-bold text-gray-400 uppercase tracking-wide w-20">Votos</th>
                                            <th class="px-4 sm:px-6 py-2 text-right text-xs font-bold text-gray-400 uppercase tracking-wide w-28 hidden sm:table-cell">Porcentaje</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($candidates as $candidate)
                                        @php
                                            $resultado = $resultsMesa->firstWhere('candidate_id', $candidate->id);
                                            $votosMesa = $resultado ? (int)$resultado->votos : 0;
                                            $pctMesa   = $mnTotalVotos > 0 ? round(($votosMesa / $mnTotalVotos) * 100, 1) : 0;
                                        @endphp
                                        <tr class="hover:bg-gray-50/70 transition-colors {{ $votosMesa === 0 ? 'opacity-40' : '' }}">
                                            <td class="px-4 sm:px-6 py-2.5">
                                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-white text-xs font-bold shadow-sm"
                                                    style="background-color: {{ $candidate->color_partido }}">
                                                    {{ $candidate->numero_lista }}
                                                </span>
                                            </td>
                                            <td class="px-4 sm:px-6 py-2.5">
                                                <p class="font-semibold text-gray-900 leading-tight">{{ $candidate->nombre }}</p>
                                                <p class="text-xs text-gray-400 mt-0.5 hidden sm:block">{{ $candidate->partido }}</p>
                                            </td>
                                            <td class="px-4 sm:px-6 py-2.5 text-right">
                                                <span class="text-lg font-extrabold tabular-nums {{ $votosMesa > 0 ? 'text-gray-900' : 'text-gray-300' }}">
                                                    {{ number_format($votosMesa) }}
                                                </span>
                                            </td>
                                            <td class="px-4 sm:px-6 py-2.5 text-right hidden sm:table-cell">
                                                @if($votosMesa > 0)
                                                <div class="flex items-center justify-end gap-2">
                                                    <div class="w-16 bg-gray-100 rounded-full h-2">
                                                        <div class="h-2 rounded-full" style="width: {{ $pctMesa }}%; background-color: {{ $candidate->color_partido }}"></div>
                                                    </div>
                                                    <span class="text-xs text-gray-500 w-10 text-right tabular-nums">{{ $pctMesa }}%</span>
                                                </div>
                                                @else
                                                    <span class="text-xs text-gray-300">&mdash;</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="px-6 py-8 text-center">
                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-sm text-gray-400 italic">Sin votos registrados para esta mesa a&uacute;n.</p>
                            </div>
                            @endif

                            {{-- Pie de mesa: blanco · nulos · formulario · acta · descuadre --}}
                            @php
                                $blancoMesa     = $summaryMesa ? $summaryMesa->votos_blanco  : 0;
                                $nulosMesa      = $summaryMesa ? $summaryMesa->votos_nulos   : 0;
                                $totalesActa    = $summaryMesa ? $summaryMesa->votos_totales : 0;
                                $sumaFormulario = $mnTotalVotos + $blancoMesa + $nulosMesa;
                                $descuadre      = $totalesActa > 0 ? $totalesActa - $sumaFormulario : null;
                            @endphp
                            @if($summaryMesa)
                            <div class="border-t-2 border-gray-100 bg-gray-50 px-5 py-3">
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">Totales de la mesa</p>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    <div class="bg-white rounded-lg px-3 py-2.5 text-center shadow-sm border border-gray-100">
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-0.5">En blanco</p>
                                        <p class="text-2xl font-extrabold text-gray-700 tabular-nums">{{ number_format($blancoMesa) }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg px-3 py-2.5 text-center shadow-sm border border-gray-100">
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-0.5">Nulos</p>
                                        <p class="text-2xl font-extrabold text-red-500 tabular-nums">{{ number_format($nulosMesa) }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg px-3 py-2.5 text-center shadow-sm border border-gray-100">
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-0.5">Formulario</p>
                                        <p class="text-2xl font-extrabold text-gray-900 tabular-nums">{{ number_format($sumaFormulario) }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg px-3 py-2.5 text-center shadow-sm border-2
                                        {{ $totalesActa > 0 ? ($descuadre === 0 ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50') : 'border-gray-100' }}">
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-0.5">Acta f&iacute;sica</p>
                                        <p class="text-2xl font-extrabold tabular-nums
                                            {{ $totalesActa > 0 ? ($descuadre === 0 ? 'text-green-700' : 'text-red-700') : 'text-gray-300' }}">
                                            {{ $totalesActa > 0 ? number_format($totalesActa) : '&mdash;' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @if($descuadre !== null)
                            <div class="px-5 py-3 {{ $descuadre === 0 ? 'bg-green-50 border-t border-green-200' : 'bg-red-50 border-t-2 border-red-300' }}">
                                @if($descuadre === 0)
                                    <p class="text-sm font-bold text-green-700 flex items-center justify-center gap-1.5">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                        El acta cuadra perfectamente &mdash; {{ number_format($totalesActa) }} votos confirmados
                                    </p>
                                @else
                                    <div class="flex items-start gap-2">
                                        <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        <div>
                                            <p class="text-sm font-extrabold text-red-700">Desfase de {{ number_format(abs($descuadre)) }} voto{{ abs($descuadre) !== 1 ? 's' : '' }}</p>
                                            <p class="text-xs text-red-500 mt-0.5">Acta f&iacute;sica: {{ number_format($totalesActa) }} &bull; Formulario registrado: {{ number_format($sumaFormulario) }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            @endif
                            @if($summaryMesa->notas)
                            <div class="border-t border-gray-100 px-5 py-3 bg-amber-50">
                                <p class="text-xs font-bold text-amber-700 uppercase mb-1 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Notas / Hallazgos
                                </p>
                                <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $summaryMesa->notas }}</p>
                            </div>
                            @endif
                            @endif

                            </div>{{-- /x-show --}}
                        </div>
                        @endif
                        @endforeach {{-- fin foreach mesaNumeros --}}

                    </div>
                    @endforeach
                </div>
            @endif
        </section>

    </main>

</div>
