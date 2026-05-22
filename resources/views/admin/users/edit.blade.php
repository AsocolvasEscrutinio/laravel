<x-layouts.admin>
    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-6 space-y-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Panel</a>
            <span>/</span>
            <a href="{{ $user->isAdmin() ? route('admin.users.admins') : route('admin.users.index') }}" class="hover:text-gray-700">Usuarios</a>
            <span>/</span>
            <span class="font-semibold text-gray-800">Editar: {{ $user->name }} {{ $user->apellidos }}</span>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 bg-aso-blue">
                <h1 class="text-lg font-extrabold text-white">{{ $user->isAdmin() ? 'Editar coordinador' : 'Editar testigo' }}</h1>
                <p class="text-blue-200 text-sm mt-0.5">Deja la contraseña vacía para no cambiarla.</p>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="px-5 py-6 space-y-5">
                @csrf @method('PUT')

                {{-- Nombre y Apellidos --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nombre(s) <span class="text-red-500">*</span></label>
                        <input name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="100"
                            class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('name') border-red-400 @enderror">
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Apellidos @if($user->isTestigo())<span class="text-red-500">*</span>@endif</label>
                        <input name="apellidos" type="text" value="{{ old('apellidos', $user->apellidos) }}" {{ $user->isTestigo() ? 'required' : '' }} maxlength="100"
                            class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('apellidos') border-red-400 @enderror">
                        @error('apellidos') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Identificación --}}
                @if($user->isTestigo())
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Teléfono</label>
                    <div class="block w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-600 font-mono">{{ $user->telefono }}</div>
                    <p class="mt-0.5 text-xs text-gray-400">El teléfono se edita en el campo de contacto más abajo.</p>
                </div>
                @else
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Correo electrónico <span class="text-red-500">*</span>
                        <span class="ml-1 text-xs font-normal text-gray-400">(usado para iniciar sesión)</span>
                    </label>
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="191"
                        class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('email') border-red-400 @enderror">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                @endif

                {{-- Username --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nombre de usuario <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-bold">@</span>
                        <input name="username" type="text" value="{{ old('username', $user->username) }}" required maxlength="50"
                            class="block w-full pl-8 border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('username') border-red-400 @enderror">
                    </div>
                    @error('username') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Teléfono y Ciudad --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Teléfono @if($user->isTestigo())<span class="text-red-500">*</span>@endif</label>
                        <input name="telefono" type="tel" value="{{ old('telefono', $user->telefono) }}" {{ $user->isTestigo() ? 'required' : '' }} maxlength="15"
                            inputmode="numeric" pattern="[0-9]*"
                            oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                            class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('telefono') border-red-400 @enderror">
                        @error('telefono') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Ciudad / Zona @if($user->isTestigo())<span class="text-red-500">*</span>@endif</label>
                        <select name="ciudad" {{ $user->isTestigo() ? 'required' : '' }}
                            class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('ciudad') border-red-400 @enderror">
                            <option value="">— Seleccionar —</option>
                            <option value="bilbao" {{ old('ciudad', $user->ciudad) === 'bilbao' ? 'selected' : '' }}>Bilbao</option>
                            <option value="madrid" {{ old('ciudad', $user->ciudad) === 'madrid' ? 'selected' : '' }}>Madrid</option>
                        </select>
                        @error('ciudad') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Estado --}}
                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <input type="hidden" name="activo" value="0">
                    <input type="checkbox" name="activo" id="activo" value="1"
                        {{ old('activo', $user->activo) ? 'checked' : '' }}
                        class="w-5 h-5 rounded text-aso-blue focus:ring-blue-300">
                    <label for="activo" class="text-sm font-bold text-gray-700">
                        Cuenta activa
                        <span class="font-normal text-gray-500">(desmarcar para bloquear el acceso)</span>
                    </label>
                </div>

                {{-- Permisos (solo admins con el permiso gestionar-admins) --}}
                @if($user->isAdmin() && $puedeCrearAdmin)
                <div class="p-3 bg-purple-50 border border-purple-200 rounded-xl">
                    <p class="text-xs font-bold text-purple-700 mb-2 uppercase tracking-wide">Permisos del coordinador</p>
                    <div class="space-y-2">
                        @foreach([
                            'puede_crear_admins'       => 'Puede crear y editar otros coordinadores',
                            'puede_auditar_descuadres' => 'Puede auditar y revisar descuadres',
                        ] as $perm => $label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="permisos[]" value="{{ $perm }}"
                                {{ in_array($perm, old('permisos', $user->permisos ?? [])) ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                            <span class="text-sm text-gray-700">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                    <p class="text-xs text-purple-500 mt-2">Sin permisos marcados → acceso total (admin sin restricciones).</p>
                </div>
                @endif

                {{-- Admin responsable (solo testigos) --}}
                @if($user->isTestigo())
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Coordinador responsable</label>
                    <select name="admin_id"
                        class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('admin_id') border-red-400 @enderror">
                        <option value="">— Sin asignar —</option>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" {{ old('admin_id', $user->admin_id) == $admin->id ? 'selected' : '' }}>
                                {{ $admin->name }} {{ $admin->apellidos }}
                            </option>
                        @endforeach
                    </select>
                    @error('admin_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                @endif

                {{-- Mesas por día de semana (solo testigos) --}}
                @if($user->isTestigo())
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Mesas asignadas por día
                        <span class="ml-1 text-xs font-normal text-gray-400">(opcional)</span>
                    </label>
                    <div class="border border-gray-200 rounded-xl overflow-hidden divide-y divide-gray-100">
                        @php $dias = ['lunes' => 'Lunes', 'martes' => 'Martes', 'miercoles' => 'Miércoles', 'jueves' => 'Jueves', 'viernes' => 'Viernes', 'sabado' => 'Sábado', 'domingo' => 'Domingo']; @endphp
                        @foreach($dias as $dia => $label)
                        <div class="flex items-center gap-3 px-4 py-2.5">
                            <span class="text-xs font-extrabold text-gray-500 uppercase w-16 flex-shrink-0">{{ $label }}</span>
                            <div class="flex flex-wrap gap-1.5 flex-1" id="mesas-{{ $dia }}">
                                @foreach(old('asignaciones.' . $dia, $asignaciones[$dia] ?? []) as $m)
                                    @if(trim($m) !== '')
                                    <div class="flex items-center gap-0.5">
                                        <input name="asignaciones[{{ $dia }}][]" type="number" value="{{ $m }}" min="1" max="9999" step="1" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')" placeholder="#" class="w-14 border border-gray-300 rounded-lg px-2 py-1 text-sm text-center font-bold focus:ring-2 focus:ring-blue-200 focus:border-aso-blue">
                                        <button type="button" onclick="this.closest('div').remove()" class="text-gray-300 hover:text-red-500 font-bold text-base leading-none">&times;</button>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                            <button type="button" onclick="addMesaDia('{{ $dia }}')" class="text-xs text-aso-blue font-bold hover:underline flex-shrink-0">+ Añadir</button>
                        </div>
                        @error('asignaciones.' . $dia)<p class="px-4 pb-2 text-xs text-red-600">{{ $message }}</p>@enderror
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Contraseña (opcional en edición) --}}
                <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-xl space-y-3">
                    <p class="text-xs font-bold text-yellow-700 uppercase">Cambiar contraseña — opcional</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nueva contraseña</label>
                            <input name="password" type="password" autocomplete="new-password"
                                class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('password') border-red-400 @enderror">

                            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Confirmar nueva contraseña</label>
                            <input name="password_confirmation" type="password" autocomplete="new-password"
                                class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue">
                        </div>
                    </div>
                </div>

                {{-- Botones --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ $user->isAdmin() ? route('admin.users.admins') : route('admin.users.index') }}"
                        class="flex-1 text-center py-3 border-2 border-gray-300 text-gray-600 rounded-xl font-bold hover:bg-gray-50 transition text-sm">
                        Cancelar
                    </a>
                    <button type="submit"
                        class="flex-1 py-3 bg-aso-blue text-white rounded-xl font-bold hover:opacity-90 transition text-sm">
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>

    </div>

    <script>
    function addMesaDia(dia) {
        var c = document.getElementById('mesas-' + dia);
        var d = document.createElement('div');
        d.className = 'flex items-center gap-0.5';
        d.innerHTML = '<input name="asignaciones[' + dia + '][]" type="number" min="1" max="9999" step="1" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,\'\')" placeholder="#" class="w-14 border border-gray-300 rounded-lg px-2 py-1 text-sm text-center font-bold focus:ring-2 focus:ring-blue-200 focus:border-aso-blue"><button type="button" onclick="this.closest(\'div\').remove()" class="text-gray-300 hover:text-red-500 font-bold text-base leading-none">&times;</button>';
        c.appendChild(d);
        d.querySelector('input').focus();
    }
    </script>
</x-layouts.admin>
