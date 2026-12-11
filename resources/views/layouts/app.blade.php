@php
    // Skeleton del dashboard: solo al entrar tras el login (flag de sesión o referer)
    // y únicamente en la página del dashboard. El flag se consume al primer uso.
    $mostrarSkeleton = request()->routeIs('dashboard')
        && (session()->pull('is_from_login', false)
            || str_contains((string) request()->headers->get('referer', ''), '/login'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'VigiFact') }}</title>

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

    <style>
        /* Utilidad para ocultar scrollbar */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Estilo general para scrollbars de la app */
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        /* Barra de progreso de navegación de Livewire con el color de la marca */
        :root {
            --livewire-progress-bar-color: #1A2B44;
        }

        /* Entrada sutil del contenido al cambiar de pantalla */
        @keyframes subtleFadeIn {
            0% {
                opacity: 0;
                transform: translateY(6px);
            }

            100% {
                opacity: 1;
                transform: none;
            }
        }

        .animate-fade-in-up {
            animation: subtleFadeIn 0.35s ease-out;
        }

        /* Salida suave del contenido al navegar (SPA): sin parpadeos ni saltos */
        .page-transitioning {
            opacity: 0.78 !important;
            pointer-events: none;
            transition: opacity 0.15s ease-out !important;
        }
    </style>

    <!-- Scripts -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1/dist/apexcharts.min.js" defer></script>

    <script>
        // Impide que el navegador restaure desde la caché una página autenticada
        // tras cerrar sesión (botón "atrás" / BFCache).
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</head>

<body class="font-sans antialiased bg-sovereign-blue text-slate-900 h-screen flex overflow-hidden">

    @persist('sidebar')
    <!-- SideNavBar: el estado Alpine vive en este contenedor persistido para que
         no se pierda al navegar (SPA) ni dependa de elementos que se recrean -->
    <div x-data="{ abierto: false, currentPath: window.location.pathname }"
        x-on:livewire:navigated.document="currentPath = window.location.pathname; abierto = false"
        x-on:abrir-sidebar.window="abierto = true" class="flex-shrink-0">
        <!-- Mobile sidebar backdrop: hermano del aside para que no tape sus enlaces -->
        <div x-show="abierto" x-transition.opacity class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
            style="display: none;" @click="abierto = false"></div>

        <aside :class="abierto ? 'translate-x-0' : '-translate-x-full'"
            class="bg-sovereign-blue text-white h-screen w-64 flex flex-col flex-shrink-0 shadow-2xl lg:shadow-none z-40 fixed inset-y-0 left-0 -translate-x-full lg:relative lg:translate-x-0 transition-transform duration-300 ease-out">
            <!-- Header (Logo) -->
            <div class="px-6 pt-6 pb-5 flex items-center justify-between">
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 group focus:outline-none">
                    <div class="h-9 w-9 rounded-xl bg-white/10 ring-1 ring-white/15 flex items-center justify-center text-white transition-colors group-hover:bg-white/15">
                        <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                    </div>
                    <h1 class="text-xl font-semibold text-white tracking-tight">
                        Vigi<span class="font-light text-white/80">Fact</span>
                    </h1>
                </a>
                <button type="button" @click="abierto = false" aria-label="Cerrar menú"
                    class="p-1.5 text-white/70 hover:text-white hover:bg-white/10 rounded-full lg:hidden focus:outline-none">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <div class="mx-6 h-px bg-white/10"></div>

            <!-- Navigation Menu -->
            <nav class="flex-1 overflow-y-auto pl-4 pr-4 lg:pr-0 py-6 space-y-1.5 scrollbar-hide" aria-label="Menú principal">
                <x-sidebar-link href="{{ route('dashboard') }}" icono="home"
                    :secciones="['/dashboard']">Inicio</x-sidebar-link>

                @canany(['clientes.ver', 'clientes.crear', 'clientes.editar', 'clientes.eliminar'])
                    <x-sidebar-link href="{{ route('clientes') }}" icono="group"
                        :secciones="['/clientes']">Clientes</x-sidebar-link>
                @endcanany

                @canany(['productos.ver', 'productos.crear', 'productos.editar', 'productos.eliminar'])
                    <x-sidebar-link href="{{ route('productos.index') }}" icono="inventory_2"
                        :secciones="['/productos']">Productos</x-sidebar-link>
                @endcanany

                @canany(['facturas.ver', 'facturas.crear', 'facturas.editar', 'facturas.eliminar'])
                    <x-sidebar-link href="{{ route('facturas') }}" icono="receipt_long"
                        :secciones="['/facturas']">Facturas</x-sidebar-link>
                @endcanany

                @canany(['gastos.ver', 'gastos.crear', 'gastos.editar', 'gastos.eliminar'])
                    <x-sidebar-link href="{{ route('gastos') }}" icono="receipt"
                        :secciones="['/gastos']">Gastos</x-sidebar-link>
                @endcanany

                @canany(['empresa.gestionar', 'usuarios.ver'])
                    <div class="py-3 pl-2 pr-0 lg:pr-5">
                        <div class="h-px w-full bg-white/10"></div>
                    </div>

                    <x-sidebar-link href="{{ route('settings.empresa') }}" icono="settings" :secciones="['/settings', '/usuarios', '/roles']">Configuración</x-sidebar-link>
                @endcanany
            </nav>

            <!-- Footer Actions -->
            <div class="px-4 py-4 border-t border-white/10 mt-auto">
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit"
                        class="w-full group relative flex items-center gap-3.5 px-4 h-11 rounded-full transition-colors text-white/75 hover:bg-white/10 hover:text-red-300">
                        <span class="material-symbols-outlined text-[20px] shrink-0 transition-colors">logout</span>
                        <span class="text-sm tracking-wide font-medium">Cerrar sesión</span>
                    </button>
                </form>
            </div>

            @if ($mostrarSkeleton)
                <!-- Skeleton del sidebar: tapa el menú real tras el login y se
                     desvanece con el del dashboard (ver script al final). -->
                <x-skeleton-sidebar />
            @endif
        </aside>
    </div>
    @endpersist

    <!-- Main Content Area Wrapper -->
    <div class="flex-1 flex flex-col h-screen min-w-0 overflow-hidden bg-white lg:rounded-tl-[2rem]">

        <!-- TopNavBar -->
        <header
            class="bg-white w-full h-16 border-b border-slate-200 flex justify-between items-center px-4 md:px-8 flex-shrink-0 z-20">
            <!-- Left: Menu Icon for collapse -->
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('abrir-sidebar'))" aria-label="Abrir menú"
                class="p-2 -ml-2 text-slate-500 hover:bg-slate-100 rounded-full lg:hidden focus:outline-none shrink-0">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <div class="flex-1 flex items-center ml-4 lg:ml-0 overflow-x-auto scrollbar-hide">
                @hasSection('breadcrumbs')
                    @yield('breadcrumbs')
                @endif
            </div> <!-- Spacer for desktop / Breadcrumbs -->

            <!-- Right: Trailing Actions -->
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-1 border-r border-slate-200 pr-4">
                    <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors">
                        <span class="material-symbols-outlined text-[20px]">notifications</span>
                    </button>
                    <button
                        class="p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors hidden sm:block">
                        <span class="material-symbols-outlined text-[20px]">help_outline</span>
                    </button>
                </div>

                <!-- Avatar Profile Dropdown -->
                <div x-data="{ dropdownOpen: false }" class="relative">
                    <button @click="dropdownOpen = !dropdownOpen" @click.outside="dropdownOpen = false"
                        class="flex items-center space-x-2 pl-2 focus:outline-none">
                        <div
                            class="w-8 h-8 rounded-full bg-sovereign-blue text-white flex items-center justify-center font-bold text-sm overflow-hidden">
                            @if (Auth::user()->avatar_path)
                                <img src="{{ Storage::url(Auth::user()->avatar_path) }}" class="w-full h-full object-cover" alt="Foto de perfil">
                            @else
                                {{ substr(Auth::user()->name, 0, 1) }}
                            @endif
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-sm font-medium text-slate-700">{{ Auth::user()->name }}</p>
                        </div>
                        <span class="material-symbols-outlined text-slate-400 text-[20px]">arrow_drop_down</span>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="dropdownOpen" x-transition
                        class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-slate-200 py-1"
                        style="display: none;">
                        <a href="{{ route('profile') }}"
                            class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100" wire:navigate>Perfil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-slate-100">Cerrar sesión</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Canvas Area -->
        <main class="flex-1 overflow-y-auto bg-white p-4 md:p-8">
            <div class="relative w-full">
                @if ($mostrarSkeleton)
                    <!-- Skeleton del dashboard: se superpone al contenido real y se
                             desvanece tras una pausa simulada (ver script al final). -->
                    <div id="skeleton-dashboard" class="absolute inset-0 z-20 transition-opacity duration-300">
                        <x-skeleton-dashboard />
                    </div>
                @endif
                <div id="actual-page-content"
                    class="w-full transition-opacity duration-300 {{ $mostrarSkeleton ? 'opacity-0' : '' }}">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>

    <x-toast />
    @livewireScripts

    <script>
        (function () {
            var skeletonProcesado = false;

            // Skeleton post-login: pausa simulada, desvanecimiento del skeleton
            // (dashboard + sidebar) y entrada suave del contenido real.
            function handleLoginSkeleton() {
                var skeleton = document.getElementById('skeleton-dashboard');
                var skeletonSidebar = document.getElementById('skeleton-sidebar');
                var contenido = document.getElementById('actual-page-content');

                // Al navegar, Livewire restaura el sidebar persistido desde su
                // template, que todavía contiene el skeleton: se vuelve a quitar
                // para que no reaparezca en otras pantallas.
                if (!skeleton && skeletonSidebar) {
                    skeletonSidebar.remove();
                    return;
                }

                if (!skeleton || !contenido || skeletonProcesado) return;
                skeletonProcesado = true;

                setTimeout(function () {
                    contenido.classList.remove('opacity-0');
                    contenido.classList.add('opacity-100', 'animate-fade-in-up');
                    skeleton.style.opacity = '0';
                    if (skeletonSidebar) skeletonSidebar.style.opacity = '0';

                    setTimeout(function () {
                        skeleton.remove();
                        if (skeletonSidebar) skeletonSidebar.remove();
                        setTimeout(function () {
                            contenido.classList.remove('animate-fade-in-up');
                        }, 400);
                    }, 300);
                }, 800);
            }

            if (!window.__vigifactNavegacionLista) {
                window.__vigifactNavegacionLista = true;

                // Transición limpia entre pantallas (SPA): atenúa sutilmente mientras
                // carga y muestra el contenido directo sin destellos ni saltos.
                document.addEventListener('livewire:navigate', function () {
                    var contenido = document.getElementById('actual-page-content');
                    if (contenido) contenido.classList.add('page-transitioning');
                });

                document.addEventListener('livewire:navigated', function () {
                    var contenido = document.getElementById('actual-page-content');
                    if (contenido) contenido.classList.remove('page-transitioning');
                    handleLoginSkeleton();
                });

                document.addEventListener('DOMContentLoaded', function () {
                    var contenido = document.getElementById('actual-page-content');
                    if (contenido) contenido.classList.remove('page-transitioning');
                    handleLoginSkeleton();
                });

                // Al volver con el botón atrás (BFCache) no deben quedar estados residuales.
                window.addEventListener('pageshow', function (e) {
                    if (e.persisted) {
                        var contenido = document.getElementById('actual-page-content');
                        if (contenido) contenido.classList.remove('page-transitioning');
                    }
                });
            }

            // Primer ingreso tras el login vía navegación SPA: este script se
            // re-ejecuta después del swap, así que se intenta aquí también.
            handleLoginSkeleton();
        })();
    </script>
</body>

</html>