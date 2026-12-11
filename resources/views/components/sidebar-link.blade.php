{{-- Enlace del menú lateral. El estado activo se calcula en el servidor (primera
pintada correcta al recargar) y Alpine lo mantiene actualizado al navegar.
Los bindings :class usan sintaxis de OBJETO (no strings): así Alpine quita
las clases activas pintadas por el servidor cuando el enlace deja de estar
activo (con strings no las quita y el highlight se queda en la opción vieja).
Props: href (requerido), icono (ícono de Material Symbols), secciones (prefijos
de URL que activan el enlace).
Uso: <x-sidebar-link href="{{ route('clientes') }}" icono="group" :secciones="['/clientes']">Clientes</x-sidebar-link>
--}}
@props(['href', 'icono', 'secciones' => []])

@php
    // Estado activo según la URL actual (servidor): evita que al recargar la página
    // el sidebar pinte primero sin resaltado y luego Alpine lo aplique.
    $activo = collect($secciones)->contains(function ($seccion) {
        $seccion = ltrim($seccion, '/');

        return request()->is($seccion) || request()->is($seccion . '/*');
    });

    // Clases estáticas del estado inicial (las mismas que evalúa Alpine al navegar).
    $clasesEnlace = $activo
        ? 'sidebar-link-activo bg-white text-sovereign-blue rounded-full lg:rounded-r-none'
        : 'text-white/75 hover:bg-white/10 hover:text-white rounded-full lg:mr-4';

    $clasesIcono = $activo
        ? 'text-sovereign-blue'
        : 'text-white/75 group-hover:text-white';

    $estiloIcono = $activo ? "font-variation-settings: 'FILL' 1;" : '';

    $pesoEtiqueta = $activo ? 'font-semibold' : 'font-medium';

    // Condición Alpine: la URL actual coincide con alguna sección.
    $expresionActiva = '[' . collect($secciones)
        ->map(fn($seccion) => "'" . $seccion . "'")
        ->implode(', ')
        . '].some(seccion => currentPath === seccion || currentPath.startsWith(seccion + \'/\'))';

    // Objetos de clases condicionales: cada clase se agrega si la condición da true
    // y se QUITA si da false (aunque venga pintada en el HTML del servidor).
    $objetoClasesEnlace = "{
        'sidebar-link-activo': {$expresionActiva},
        'bg-white': {$expresionActiva},
        'text-sovereign-blue': {$expresionActiva},
        'lg:rounded-r-none': {$expresionActiva},
        'text-white/75': !({$expresionActiva}),
        'hover:bg-white/10': !({$expresionActiva}),
        'hover:text-white': !({$expresionActiva}),
        'lg:mr-4': !({$expresionActiva}),
    }";

    $objetoClasesIcono = "{
        'text-sovereign-blue': {$expresionActiva},
        'text-white/75': !({$expresionActiva}),
        'group-hover:text-white': !({$expresionActiva}),
    }";

    $objetoPesoEtiqueta = "{ 'font-semibold': {$expresionActiva}, 'font-medium': !({$expresionActiva}) }";
@endphp

<a href="{{ $href }}" wire:navigate @click="currentPath = new URL($el.href).pathname; abierto = false"
    :class="{{ $objetoClasesEnlace }}" :aria-current="{{ $expresionActiva }} ? 'page' : null"
    class="group relative flex items-center gap-3.5 px-4 h-12 rounded-full {{ $clasesEnlace }}"
    @if ($activo) aria-current="page" @endif>
    <span class="material-symbols-outlined text-[21px] shrink-0 {{ $clasesIcono }}"
        :class="{{ $objetoClasesIcono }}"
        :style="{{ $expresionActiva }} ? 'font-variation-settings: \'FILL\' 1;' : ''" @if ($activo)
        style="{{ $estiloIcono }}" @endif>{{ $icono }}</span>
    <span class="text-sm tracking-wide {{ $pesoEtiqueta }}" :class="{{ $objetoPesoEtiqueta }}">{{ $slot }}</span>
</a>
