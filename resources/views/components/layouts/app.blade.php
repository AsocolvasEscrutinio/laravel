<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title ?? 'Escrutinio Electoral — Asocolvas' }}</title>
    <link rel="icon" type="image/png" href="/logo-asocolvas.png">

    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'aso-blue':   '#003087',
                        'aso-yellow': '#FCD116',
                        'aso-red':    '#CE1126',
                        // mantener alias anterior por si se usa en algún sitio
                        registraduria: '#003087',
                    }
                }
            }
        }
    </script>

    @livewireStyles

    <style>
        body { background-color: #f0f4f8; }
        .aso-stripe {
            background: linear-gradient(135deg, #FCD116 33.33%, #003087 33.33%, #003087 66.66%, #CE1126 66.66%);
        }
        /* Quitar flechas arriba/abajo de inputs numericos */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col">

    {{-- Franja decorativa superior con los colores de la bandera colombiana --}}
    <div class="h-1.5 w-full aso-stripe"></div>

    {{-- Header con logo --}}
    <header class="bg-white shadow-sm py-4">
        <div class="max-w-md mx-auto px-4 flex justify-center">
            <img src="/logo-asocolvas.png" alt="Asocolvas" class="h-10 sm:h-14 w-auto">
        </div>
    </header>

    <main class="flex-1 flex items-start sm:items-center justify-center p-3 sm:p-4 py-4 sm:py-8">
        <div class="max-w-md w-full">
            {{ $slot }}
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-aso-blue text-white py-4">
        <div class="text-center space-y-1">
            <p class="text-xs text-blue-200">
                Desarrollado por <span class="font-bold text-white">Andoni Cuesta &middot; Josu&eacute; Mateo &middot; Alayn Armentia</span>
            </p>
            <p class="text-xs text-blue-300">
                &copy; {{ date('Y') }} Derechos Reservados &mdash; <span class="font-bold">ASOCOLVAS</span>
            </p>
        </div>
    </footer>

    {{-- Franja decorativa inferior --}}
    <div class="h-1.5 w-full aso-stripe"></div>

    @livewireScripts
</body>
</html>
