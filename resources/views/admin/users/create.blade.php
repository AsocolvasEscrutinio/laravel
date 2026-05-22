<x-layouts.admin>
    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-6 space-y-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Panel</a>
            <span>/</span>
            <a href="{{ request('role') === 'admin' ? route('admin.users.admins') : route('admin.users.index') }}" class="hover:text-gray-700">Usuarios</a>
            <span>/</span>
            <span class="font-semibold text-gray-800">Nuevo usuario</span>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 bg-aso-blue">
                <h1 class="text-lg font-extrabold text-white">Crear nuevo usuario</h1>
                <p class="text-blue-200 text-sm mt-0.5">Completa todos los campos obligatorios.</p>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" x-data="{ role: '{{ old('role', request('role', 'testigo')) }}' }" class="px-5 py-6 space-y-5">
                @csrf

                {{-- Nombre y Apellidos --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nombre(s) <span class="text-red-500">*</span></label>
                        <input name="name" type="text" value="{{ old('name') }}" required maxlength="100"
                            class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('name') border-red-400 @enderror">
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Apellidos <span class="text-red-500">*</span></label>
                        <input name="apellidos" type="text" value="{{ old('apellidos') }}" required maxlength="100"
                            class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('apellidos') border-red-400 @enderror">
                        @error('apellidos') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Admin responsable (solo testigos) --}}
                <div x-show="role === 'testigo'">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Coordinador responsable</label>
                    <select name="admin_id"
                        class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('admin_id') border-red-400 @enderror">
                        <option value="">— Sin asignar —</option>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" {{ old('admin_id') == $admin->id ? 'selected' : '' }}>
                                {{ $admin->name }} {{ $admin->apellidos }}
                            </option>
                        @endforeach
                    </select>
                    @error('admin_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Email (solo administradores) --}}
                <div x-show="role === 'admin'">
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Correo electrónico <span class="text-red-500">*</span>
                        <span class="ml-1 text-xs font-normal text-gray-400">(usado para iniciar sesión)</span>
                    </label>
                    <input name="email" type="email" value="{{ old('email') }}" :required="role === 'admin'" maxlength="191"
                        class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('email') border-red-400 @enderror">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Username --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Nombre de usuario <span class="text-red-500">*</span>
                        <span class="ml-1 text-xs font-normal text-gray-400">(sin espacios, solo letras, números, _ y -)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-bold">@</span>
                        <input name="username" type="text" value="{{ old('username') }}" required maxlength="50"
                            class="block w-full pl-8 border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('username') border-red-400 @enderror">
                    </div>
                    @error('username') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Teléfono y Ciudad --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Teléfono <span class="text-red-500">*</span></label>
                        <input name="telefono" type="tel" value="{{ old('telefono') }}" required maxlength="15"
                            inputmode="numeric" pattern="[0-9]*"
                            oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                            class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('telefono') border-red-400 @enderror">
                        @error('telefono') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Ciudad / Zona <span class="text-red-500">*</span></label>
                        <select name="ciudad" required
                            class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('ciudad') border-red-400 @enderror">
                            <option value="">— Seleccionar —</option>
                            <option value="bilbao"  {{ old('ciudad') === 'bilbao'  ? 'selected' : '' }}>Bilbao</option>
                            <option value="madrid"  {{ old('ciudad') === 'madrid'  ? 'selected' : '' }}>Madrid</option>
                        </select>
                        @error('ciudad') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Rol (solo si el admin actual puede crear admins) --}}
                @if($puedeCrearAdmin)
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Rol del usuario <span class="text-red-500">*</span></label>
                    <div class="flex gap-3">
                        <label class="flex-1 flex items-center gap-2 p-3 border-2 rounded-xl cursor-pointer transition"
                            :class="role === 'testigo' ? 'border-aso-blue bg-blue-50' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="role" value="testigo" x-model="role" class="sr-only">
                            <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center flex-shrink-0"
                                :class="role === 'testigo' ? 'border-aso-blue bg-aso-blue' : 'border-gray-400'">
                                <div x-show="role === 'testigo'" class="w-2 h-2 rounded-full bg-white"></div>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Testigo</p>
                                <p class="text-xs text-gray-500">Registra votos en su mesa</p>
                            </div>
                        </label>
                        <label class="flex-1 flex items-center gap-2 p-3 border-2 rounded-xl cursor-pointer transition"
                            :class="role === 'admin' ? 'border-purple-600 bg-purple-50' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="role" value="admin" x-model="role" class="sr-only">
                            <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center flex-shrink-0"
                                :class="role === 'admin' ? 'border-purple-600 bg-purple-600' : 'border-gray-400'">
                                <div x-show="role === 'admin'" class="w-2 h-2 rounded-full bg-white"></div>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Coordinador</p>
                                <p class="text-xs text-gray-500">Accede al panel de coordinación</p>
                            </div>
                        </label>
                    </div>

                    {{-- Permisos — solo para admin --}}
                    <div x-show="role === 'admin'" x-transition class="mt-3 p-3 bg-purple-50 border border-purple-200 rounded-xl">
                        <p class="text-xs font-bold text-purple-700 mb-2 uppercase tracking-wide">Permisos del coordinador</p>
                        <div class="space-y-2">
                            @foreach([
                                'puede_crear_admins'       => 'Puede crear y editar otros coordinadores',
                                'puede_auditar_descuadres' => 'Puede auditar y revisar descuadres',
                            ] as $perm => $label)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="permisos[]" value="{{ $perm }}"
                                    {{ in_array($perm, old('permisos', [])) ? 'checked' : '' }}
                                    class="w-4 h-4 rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                <span class="text-sm text-gray-700">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-purple-500 mt-2">Sin permisos marcados → acceso total (admin sin restricciones).</p>
                    </div>
                </div>
                @else
                {{-- Sin permiso para crear admins: solo testigos --}}
                <input type="hidden" name="role" value="testigo">
                @endif

                {{-- Mesas por día de semana (solo testigos) --}}
                <div x-show="role === 'testigo'">
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Mesas asignadas por día
                        <span class="ml-1 text-xs font-normal text-gray-400">(opcional — añade las mesas de cada día)</span>
                    </label>
                    <div class="border border-gray-200 rounded-xl overflow-hidden divide-y divide-gray-100">
                        @php $dias = ['lunes' => 'Lunes', 'martes' => 'Martes', 'miercoles' => 'Miércoles', 'jueves' => 'Jueves', 'viernes' => 'Viernes', 'sabado' => 'Sábado', 'domingo' => 'Domingo']; @endphp
                        @foreach($dias as $dia => $label)
                        <div class="flex items-center gap-3 px-4 py-2.5">
                            <span class="text-xs font-extrabold text-gray-500 uppercase w-16 flex-shrink-0">{{ $label }}</span>
                            <div class="flex flex-wrap gap-1.5 flex-1" id="mesas-{{ $dia }}">
                                @foreach(old('asignaciones.' . $dia, []) as $m)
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

                {{-- Contraseña --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Contraseña <span class="text-red-500">*</span></label>
                        <input name="password" type="password" autocomplete="new-password"
                            class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue @error('password') border-red-400 @enderror">

                        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Confirmar contraseña <span class="text-red-500">*</span></label>
                        <input name="password_confirmation" type="password" autocomplete="new-password"
                            class="block w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-aso-blue">
                    </div>
                </div>

                {{-- Botones --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ request('role') === 'admin' ? route('admin.users.admins') : route('admin.users.index') }}"
                        class="flex-1 text-center py-3 border-2 border-gray-300 text-gray-600 rounded-xl font-bold hover:bg-gray-50 transition text-sm">
                        Cancelar
                    </a>
                    <button type="submit"
                        class="flex-1 py-3 bg-aso-blue text-white rounded-xl font-bold hover:opacity-90 transition text-sm">
                        Crear usuario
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
