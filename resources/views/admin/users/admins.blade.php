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
                    <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900">Gesti&oacute;n de coordinadores</h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                        {{ $admins->total() }} registrados
                    </span>
                </div>
            </div>
            @can('gestionar-admins')
            <a href="{{ route('admin.users.create', ['role' => 'admin']) }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-purple-600 text-white font-bold rounded-xl hover:opacity-90 transition shadow-sm w-full sm:w-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nuevo coordinador
            </a>
            @endcan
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

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

            @if($admins->isEmpty())
                <div class="px-6 py-16 text-center text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <p class="font-medium text-gray-500">No hay coordinadores registrados.</p>
                    @can('gestionar-admins')
                    <a href="{{ route('admin.users.create', ['role' => 'admin']) }}" class="mt-3 inline-block text-purple-600 font-bold hover:underline">Crear el primer coordinador &rarr;</a>
                    @endcan
                </div>
            @else

            {{-- ═══ MÓVIL: tarjetas ═══ --}}
            <div class="sm:hidden divide-y divide-gray-100">
                @foreach($admins as $admin)
                <div class="px-4 py-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="font-extrabold text-gray-900 text-sm">{{ $admin->name }} {{ $admin->apellidos }}</p>
                                @if($admin->activo)
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>Activo
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-400 inline-block"></span>Inactivo
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $admin->email }}</p>
                            <p class="text-xs text-gray-400">&#64;{{ $admin->username }}</p>
                            @if($admin->permisos)
                                <div class="flex flex-wrap gap-1 mt-1">
                                    @php $permLabels = ['puede_crear_admins' => 'Gestionar Coordinadores', 'puede_auditar_descuadres' => 'Ver Resultados']; @endphp
                                    @foreach($admin->permisos as $p)
                                        <span class="px-1.5 py-0.5 rounded text-xs font-semibold bg-purple-100 text-purple-700">{{ $permLabels[$p] ?? $p }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-purple-600 font-semibold mt-0.5 inline-block">Acceso total</span>
                            @endif
                        </div>
                        @can('gestionar-admins')
                        <div class="flex items-center gap-1.5 flex-shrink-0 pt-0.5">
                            <a href="{{ route('admin.users.edit', $admin) }}"
                                class="inline-flex items-center justify-center w-9 h-9 text-white bg-aso-blue hover:opacity-90 rounded-xl transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            @if($admin->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle', $admin) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-xl transition {{ $admin->activo ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                    @if($admin->activo)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </button>
                            </form>
                            @endif
                        </div>
                        @endcan
                    </div>
                </div>
                @endforeach
            </div>

            {{-- ═══ ESCRITORIO: tabla ═══ --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50">
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Coordinador</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Email / Usuario</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Ciudad</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Permisos</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-5 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($admins as $admin)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3.5">
                                <p class="font-extrabold text-gray-900">{{ $admin->name }} {{ $admin->apellidos }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-gray-700">{{ $admin->email }}</p>
                                <p class="text-xs text-gray-400">&#64;{{ $admin->username }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                @if($admin->ciudad)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-700">{{ ucfirst($admin->ciudad) }}</span>
                                @else
                                    <span class="text-gray-400 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                @if($admin->permisos)
                                    <div class="flex flex-wrap gap-1">
                                        @php $permLabels = ['puede_crear_admins' => 'Gestionar Coordinadores', 'puede_auditar_descuadres' => 'Ver Resultados']; @endphp
                                        @foreach($admin->permisos as $p)
                                            <span class="px-1.5 py-0.5 rounded text-xs font-semibold bg-purple-100 text-purple-700">{{ $permLabels[$p] ?? $p }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-purple-600 font-semibold">Acceso total</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                @if($admin->activo)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Activo
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>Inactivo
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                @can('gestionar-admins')
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $admin) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-aso-blue hover:opacity-90 rounded-lg transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Editar
                                    </a>
                                    @if($admin->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle', $admin) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-lg transition
                                                {{ $admin->activo ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                            {{ $admin->activo ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.destroy', $admin) }}"
                                        onsubmit="return confirm('¿Eliminar a {{ $admin->name }}? Esta acción es irreversible.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 text-white bg-red-500 hover:bg-red-600 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-xs text-gray-400 italic">Tu cuenta</span>
                                    @endif
                                </div>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            @if($admins->hasPages())
            <div class="px-5 py-4 border-t border-gray-200">
                {{ $admins->links() }}
            </div>
            @endif

            @endif
        </div>

    </div>
</x-layouts.admin>
