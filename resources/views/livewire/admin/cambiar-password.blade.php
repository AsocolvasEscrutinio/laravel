<div class="min-h-screen bg-gray-100">

    {{-- BARRA SUPERIOR --}}
    <header class="bg-aso-blue shadow-md">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-3 sm:py-4 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <div class="bg-white/20 rounded-lg p-1.5 sm:p-2 flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-white leading-tight">Cambiar Contrase&ntilde;a</h1>
                    <p class="text-blue-200 text-xs hidden sm:block">Sistema de Escrutinio Electoral</p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white text-sm font-medium px-2 sm:px-3 py-2 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="hidden sm:inline">Dashboard</span>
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

    <main class="max-w-lg mx-auto px-4 py-8 sm:py-12">

        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 shadow-sm">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
                <h2 class="text-lg font-bold text-gray-800">Cambiar contrase&ntilde;a</h2>
                <p class="text-sm text-gray-500 mt-0.5">Escribe la nueva contrase&ntilde;a para tu cuenta: <strong>{{ auth()->user()->username }}</strong></p>
            </div>

            <form wire:submit.prevent="cambiar" class="px-6 py-6 space-y-5">

                {{-- Nueva contraseña --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Nueva contrase&ntilde;a
                    </label>
                    <input type="password"
                        wire:model.defer="password_nueva"
                        autocomplete="new-password"
                        placeholder="Ingresa la nueva contrase&ntilde;a"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password_nueva') border-red-400 bg-red-50 @enderror">
                    @error('password_nueva')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Botón submit --}}
                <div class="pt-1">
                    <button type="submit"
                        class="w-full bg-aso-blue hover:bg-blue-900 text-white font-bold text-sm py-2.5 rounded-lg transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7"/>
                        </svg>
                        Guardar nueva contrase&ntilde;a
                    </button>
                </div>

            </form>
        </div>

    </main>
</div>
