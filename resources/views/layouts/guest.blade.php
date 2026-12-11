<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Favicon: marca V de VigiFact sobre el azul de la marca -->
        <link rel="icon" type="image/png" sizes="32x32" href="/img/favicon-32.png?v=3">
        <link rel="icon" type="image/png" sizes="16x16" href="/img/favicon-16.png?v=3">
        <link rel="icon" type="image/png" sizes="512x512" href="/img/favicon-512.png?v=3">
        <link rel="apple-touch-icon" sizes="180x180" href="/img/apple-touch-icon.png?v=3">

        <!-- Iconos: fuente autoalojada en /fonts (declarada en app.css con font-display: block).
             El script oculta las ligaduras brevemente hasta que la fuente esté lista. -->

        <script>
            if (document.fonts) {
                document.documentElement.classList.add('fonts-cargando');
                document.fonts.ready.then(() => document.documentElement.classList.remove('fonts-cargando'));
            }
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center font-sans selection:bg-sovereign-blue selection:text-white">
        {{ $slot }}
    </body>
</html>
