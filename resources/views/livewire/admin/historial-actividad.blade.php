<div class="min-h-screen bg-gray-100">

    {{-- BARRA SUPERIOR --}}
    <header class="bg-aso-blue shadow-md">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-3 sm:py-4 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <div class="bg-white/20 rounded-lg p-1.5 sm:p-2 flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-white leading-tight truncate">Historial de Actividad</h1>
                    <p class="text-blue-200 text-xs hidden sm:block">Registro de acciones realizadas por coordinadores</p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white text-sm font-medium px-2 sm:px-3 py-2 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="hidden sm:inline">Panel</span>
                </a>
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
                    <button type="submit" class="flex items-center gap-1 sm:gap-2 bg-white/10 hover:bg-white/20 text-white text-sm font-medium px-2 sm:px-4 py-2 rounded-lg transition">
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

    {{-- CONTENIDO --}}
    <main class="max-w-4xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-8">

        <div class="mb-6">
            <h2 class="text-lg sm:text-2xl font-extrabold text-gray-900">Línea de tiempo</h2>
            <p class="text-sm text-gray-500 mt-0.5">Todas las acciones realizadas sobre testigos, coordinadores y asignaciones.</p>
        </div>

        @if($logs->isEmpty())
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 px-6 py-16 text-center text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="font-semibold text-gray-500">No hay actividad registrada todavía.</p>
            </div>
        @else
            <div class="relative">
                {{-- Línea vertical de la timeline --}}
                <div class="absolute left-5 top-0 bottom-0 w-0.5 bg-gray-200 hidden sm:block"></div>

                <div class="space-y-4">
                    @foreach($logs as $log)
                    @php
                        $accion = strtolower($log->accion ?? '');
                        if (str_contains($accion, 'creo') || str_contains($accion, 'creó')) {
                            $badgeClass = 'bg-green-100 text-green-700 border-green-200';
                            $iconClass  = 'bg-green-500';
                            $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>';
                        } elseif (str_contains($accion, 'edito') || str_contains($accion, 'editó')) {
                            $badgeClass = 'bg-amber-100 text-amber-700 border-amber-200';
                            $iconClass  = 'bg-amber-500';
                            $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>';
                        } elseif (str_contains($accion, 'elimino') || str_contains($accion, 'eliminó')) {
                            $badgeClass = 'bg-red-100 text-red-700 border-red-200';
                            $iconClass  = 'bg-red-500';
                            $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>';
                        } else {
                            $badgeClass = 'bg-blue-100 text-blue-700 border-blue-200';
                            $iconClass  = 'bg-blue-500';
                            $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>';
                        }
                    @endphp
                    <div class="relative flex gap-4 sm:gap-6 pl-0 sm:pl-14">
                        {{-- Icono circular --}}
                        <div class="absolute left-0 top-3 hidden sm:flex items-center justify-center w-10 h-10 rounded-full {{ $iconClass }} shadow-md flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $icon !!}</svg>
                        </div>

                        {{-- Tarjeta --}}
                        <div class="flex-1 bg-white rounded-xl shadow-sm border border-gray-100 px-4 sm:px-5 py-3 sm:py-4">
                            <div class="flex flex-wrap items-start gap-2 justify-between">
                                <div class="flex items-center gap-2 flex-wrap">
                                    {{-- Badge de tipo (mobile) --}}
                                    <span class="sm:hidden inline-flex items-center justify-center w-6 h-6 rounded-full {{ $iconClass }} shadow flex-shrink-0">
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $icon !!}</svg>
                                    </span>
                                    <span class="text-sm font-bold text-gray-900">{{ $log->accion }}</span>
                                </div>
                                <span class="text-xs text-gray-400 whitespace-nowrap">
                                    {{ $log->created_at?->diffForHumans() }}
                                </span>
                            </div>
                            <div class="mt-1.5 flex flex-wrap items-center gap-2">
                                @if($log->admin)
                                    <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span class="font-medium text-gray-700">{{ $log->admin->name }} {{ $log->admin->apellidos }}</span>
                                    </span>
                                @endif
                                @if($log->detalles)
                                    @foreach($log->detalles as $k => $v)
                                        @if($k !== 'user_id')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border {{ $badgeClass }}">
                                            {{ ucfirst($k) }}: {{ $v }}
                                        </span>
                                        @endif
                                    @endforeach
                                @endif
                                <span class="text-xs text-gray-400 ml-auto">
                                    {{ $log->created_at?->format('d/m/Y H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Paginación --}}
            <div class="mt-8">
                {{ $logs->links() }}
            </div>
        @endif
    </main>
</div>
