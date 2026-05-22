<x-layouts.admin>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">

        {{-- Encabezado --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-sm font-semibold text-gray-700 transition mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Volver al panel
                </a>
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900">Gesti&oacute;n de testigos</h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                        {{ $users->total() }} registrados
                    </span>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                <a href="{{ route('admin.users.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-aso-blue text-white font-bold rounded-xl hover:opacity-90 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nuevo testigo
                </a>
            </div>
        </div>

        {{-- Mensajes flash --}}
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-300 rounded-xl text-green-800 text-sm font-medium">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Contenedor de testigos --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

            @if($users->isEmpty())
                <div class="px-6 py-16 text-center text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="font-medium text-gray-500">No hay testigos registrados.</p>
                    <a href="{{ route('admin.users.create') }}" class="mt-3 inline-block text-aso-blue font-bold hover:underline">Crear el primer testigo &rarr;</a>
                </div>
            @else

            {{-- ═══ MÓVIL: tarjetas (oculto en sm+) ═══ --}}
            <div class="sm:hidden divide-y divide-gray-100">
                @foreach($users as $user)
                @php $canModify = $user->admin_id === null || auth()->id() === $user->admin_id; @endphp
                <div class="px-4 py-4">
                    <div class="flex items-start justify-between gap-3">
                        {{-- Info --}}
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="font-extrabold text-gray-900 text-sm leading-tight">{{ $user->name }} {{ $user->apellidos }}</p>
                                @if($user->activo)
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>Activo
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-400 inline-block"></span>Inactivo
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5">Tel. {{ $user->telefono }}</p>
                            <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                <p class="text-xs text-gray-400">&#64;{{ $user->username }}</p>
                                @if($user->ciudad)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-700">{{ ucfirst($user->ciudad) }}</span>
                                @endif
                            </div>
                            @if($user->mesas)
                            @php $allMob = $user->mesas; $shownMob = array_slice($allMob, 0, 6); $extraMob = count($allMob) - count($shownMob); @endphp
                            <div class="flex flex-wrap gap-1 mt-2">
                                @foreach($shownMob as $mesa)
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-aso-blue text-white text-xs font-bold">{{ $mesa }}</span>
                                @endforeach
                                @if($extraMob > 0)
                                    <span class="inline-flex items-center justify-center px-2 h-7 rounded-full bg-gray-200 text-gray-600 text-xs font-bold">+{{ $extraMob }}</span>
                                @endif
                            </div>
                            @else
                                <p class="text-xs text-gray-400 mt-1 italic">Sin mesas asignadas</p>
                            @endif
                            {{-- Coordinador asignado --}}
                            <p class="text-xs text-gray-600 mt-1.5">
                                @if($user->adminAsignado)
                                    <span class="font-semibold">Coord.:</span> {{ $user->adminAsignado->name }} {{ $user->adminAsignado->apellidos }}
                                @else
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-bold bg-gray-100 text-gray-500">Sin asignar</span>
                                @endif
                            </p>
                        </div>
                        {{-- Acciones icono-only --}}
                        <div class="flex items-center gap-1.5 flex-shrink-0 pt-0.5">
                            @if($canModify)
                            <a href="{{ route('admin.users.edit', $user) }}"
                                class="inline-flex items-center justify-center w-9 h-9 text-white bg-aso-blue hover:opacity-90 rounded-xl transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    title="{{ $user->activo ? 'Desactivar' : 'Activar' }}"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded-xl transition
                                        {{ $user->activo ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                    @if($user->activo)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                onsubmit="return confirm('¿Eliminar a {{ addslashes($user->name . ' ' . $user->apellidos) }}? Esta acción no se puede deshacer.')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center justify-center w-9 h-9 text-white bg-red-600 hover:bg-red-700 rounded-xl transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                            @else
                                <span class="text-xs text-gray-400 italic px-2">Sin acceso</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- ═══ ESCRITORIO: tabla (oculto en móvil) ═══ --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Testigo</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tel&eacute;fono</th>
                            <th class="hidden md:table-cell px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Ciudad</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Mesas</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Coordinador</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($users as $user)
                        @php
                            $canModify = $user->admin_id === null
                                || auth()->id() === $user->admin_id;
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ $user->name }} {{ $user->apellidos }}</p>
                                    <p class="text-xs text-gray-500">&#64;{{ $user->username }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $user->telefono }}</td>
                            <td class="hidden md:table-cell px-4 py-3">
                                @if($user->ciudad)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                        {{ ucfirst($user->ciudad) }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-xs">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($user->mesas)
                                @php $allM = $user->mesas; $shownM = array_slice($allM, 0, 4); $extraM = count($allM) - count($shownM); @endphp
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($shownM as $mesa)
                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-aso-blue text-white text-xs font-bold">{{ $mesa }}</span>
                                        @endforeach
                                        @if($extraM > 0)
                                            <span class="inline-flex items-center justify-center px-2 h-7 rounded-full bg-gray-200 text-gray-600 text-xs font-bold"
                                                title="{{ implode(', ', array_map(fn($m) => 'Mesa '.$m, $allM)) }}">+{{ $extraM }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs">Sin asignar</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($user->adminAsignado)
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $user->adminAsignado->name }} {{ $user->adminAsignado->apellidos }}</p>
                                        <p class="text-xs text-gray-400">&#64;{{ $user->adminAsignado->username }}</p>
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-500">Sin asignar</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($user->activo)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>
                                        Activo
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-400 inline-block"></span>
                                        Inactivo
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($canModify)
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-white bg-aso-blue hover:opacity-90 rounded-lg transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Editar
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium rounded-lg transition
                                                {{ $user->activo ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                            {{ $user->activo ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                        onsubmit="return confirm('¿Eliminar a {{ addslashes($user->name . ' ' . $user->apellidos) }}? Esta acción no se puede deshacer.')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-xs text-gray-400 italic px-2">Sin acceso</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            @if($users->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $users->links() }}
            </div>
            @endif

            @endif
        </div>

    </div>
</x-layouts.admin>
