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
                        registraduria: '#003087',
                    }
                }
            }
        }
    </script>

    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        .aso-stripe {
            background: linear-gradient(135deg, #FCD116 33.33%, #003087 33.33%, #003087 66.66%, #CE1126 66.66%);
        }
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }
    </style>
</head>
<body class="bg-gray-100 antialiased min-h-screen flex flex-col">

    {{-- Franja bandera colombiana --}}
    <div class="h-1.5 w-full aso-stripe flex-shrink-0"></div>

    {{-- Barra de marca superior --}}
    <div class="bg-white shadow-sm flex-shrink-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex items-center gap-3">
            <img src="/logo-asocolvas.png" alt="Asocolvas" class="h-10 w-auto">
            <div class="h-6 w-px bg-gray-200"></div>
            <span class="text-xs text-gray-500 font-medium">Sistema de Escrutinio Electoral</span>
        </div>
    </div>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="bg-aso-blue text-white py-4 flex-shrink-0">
        <div class="max-w-7xl mx-auto px-4 text-center space-y-1">
            <p class="text-xs text-blue-200">
                Desarrollado por <span class="font-bold text-white">Andoni Cuesta &middot; Josu&eacute; Mateo &middot; Alayn Armentia</span>
            </p>
            <p class="text-xs text-blue-300">
                &copy; {{ date('Y') }} Derechos Reservados &mdash; <span class="font-bold">ASOCOLVAS</span> &mdash; Asociaci&oacute;n de Colombianos y Colombianas en el Pa&iacute;s Vasco
            </p>
        </div>
    </footer>

    <div class="h-1.5 w-full aso-stripe flex-shrink-0"></div>

    @livewireScripts
</body>
</html>
