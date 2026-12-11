{{-- Skeleton del sidebar: se superpone al menú real tras el login, igual que el
     skeleton del dashboard. Simula su estructura (logo, enlaces, divisor y
     botón de salir) sobre el fondo azul de la marca, con shimmer escalonado.
     Solo es decorativo: no recibe props ni interactúa. --}}
<div id="skeleton-sidebar" class="absolute inset-0 z-40 bg-sovereign-blue flex flex-col pointer-events-none transition-opacity duration-300" aria-hidden="true">
    {{-- Logo + nombre de la app --}}
    <div class="px-6 pt-6 pb-5 flex items-center gap-3 relative overflow-hidden">
        <div class="absolute inset-0 shimmer-bg"></div>
        <div class="h-9 w-9 bg-white/10 rounded-xl relative z-10"></div>
        <div class="h-5 w-24 bg-white/10 rounded-lg relative z-10"></div>
    </div>

    <div class="mx-6 h-px bg-white/10"></div>

    {{-- Enlaces del menú --}}
    <nav class="flex-1 overflow-hidden pl-4 pr-4 lg:pr-0 py-6 space-y-1.5">
        @for ($i = 0; $i < 4; $i++)
            <div class="flex items-center gap-3.5 px-4 h-12 relative overflow-hidden">
                <div class="absolute inset-0 shimmer-bg stagger-{{ $i % 3 + 1 }}"></div>
                <div class="w-5 h-5 bg-white/10 rounded-md relative z-10"></div>
                <div class="h-3.5 w-24 bg-white/10 rounded-full relative z-10"></div>
            </div>
        @endfor

        {{-- Divisor antes de Configuración --}}
        <div class="py-3 pl-2 pr-0 lg:pr-5">
            <div class="h-px w-full bg-white/10"></div>
        </div>

        <div class="flex items-center gap-3.5 px-4 h-12 relative overflow-hidden">
            <div class="absolute inset-0 shimmer-bg stagger-2"></div>
            <div class="w-5 h-5 bg-white/10 rounded-md relative z-10"></div>
            <div class="h-3.5 w-24 bg-white/10 rounded-full relative z-10"></div>
        </div>
    </nav>

    {{-- Botón de cerrar sesión --}}
    <div class="px-4 py-4 border-t border-white/10 mt-auto">
        <div class="flex items-center gap-3.5 px-4 h-11 relative overflow-hidden">
            <div class="absolute inset-0 shimmer-bg stagger-1"></div>
            <div class="w-5 h-5 bg-white/10 rounded-md relative z-10"></div>
            <div class="h-3.5 w-24 bg-white/10 rounded-full relative z-10"></div>
        </div>
    </div>
</div>
