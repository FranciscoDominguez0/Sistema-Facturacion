@section('breadcrumbs')
    <x-breadcrumbs :links="[
        ['title' => 'Perfil', 'url' => null],
    ]" />
@endsection

<div class="mx-auto w-full max-w-6xl space-y-6 pb-12">
    <!-- Tarjeta de presentación -->
    <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
        <div class="relative h-32 bg-gradient-to-r from-slate-900 via-sovereign-blue to-slate-800">
            <!-- Patrón decorativo sutil -->
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent opacity-10"></div>
        </div>

        <div class="px-6 pb-8 sm:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div class="flex min-w-0 flex-col gap-5 sm:flex-row sm:items-start">
                    <!-- Foto de perfil squircle: es lo único que invade la franja -->
                    <div class="group relative z-10 -mt-12 flex-shrink-0 sm:-mt-14" x-data="{}">
                        <div class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-[1.25rem] border-4 border-white bg-slate-50 shadow-md transition-transform group-hover:scale-[1.02] sm:h-28 sm:w-28">
                            @if ($avatar_path_actual)
                                <img src="{{ Storage::url($avatar_path_actual) }}" class="h-full w-full object-cover" alt="Foto de perfil">
                            @else
                                <span class="material-symbols-outlined text-5xl text-slate-300">person</span>
                            @endif
                        </div>

                        <input type="file" x-ref="inputAvatar" wire:model="avatar" accept="image/png, image/jpeg, image/webp" class="hidden">
                        <button type="button" @click="$refs.inputAvatar.click()" title="Cambiar foto"
                            class="absolute inset-0 flex flex-col items-center justify-center rounded-[1.25rem] bg-slate-900/60 text-white opacity-0 backdrop-blur-sm transition-all duration-200 group-hover:opacity-100 cursor-pointer">
                            <span class="material-symbols-outlined mb-1 text-2xl">add_a_photo</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider">Cambiar</span>
                        </button>

                        @if ($avatar_path_actual)
                            <button type="button" wire:click="eliminarAvatar" title="Quitar foto"
                                class="absolute -right-2 -top-2 z-20 flex h-7 w-7 items-center justify-center rounded-full border border-slate-200 bg-white text-red-500 shadow-md transition-colors hover:border-red-500 hover:bg-red-500 hover:text-white">
                                <span class="material-symbols-outlined text-[14px]">close</span>
                            </button>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1 pb-1 sm:pt-1">
                        <h2 class="truncate text-2xl font-extrabold tracking-tight text-slate-900">{{ $nombre }}</h2>
                        <p class="mt-0.5 truncate text-sm font-medium text-slate-500">{{ $email }}</p>

                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            @forelse (auth()->user()->getRoleNames() as $rol)
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600">{{ $rol }}</span>
                            @empty
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-500">Sin rol</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Metadatos de la cuenta: aprovechan el ancho extra en pantallas grandes -->
                <div class="hidden items-center gap-6 pb-2 lg:flex lg:pt-1">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Última sesión</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-700">
                            {{ auth()->user()->last_login_at?->translatedFormat('d M Y, H:i') ?? 'Primera vez' }}
                        </p>
                    </div>
                    <div class="h-8 w-px bg-slate-200"></div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Miembro desde</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-700">
                            {{ auth()->user()->created_at?->translatedFormat('M Y') ?? '—' }}
                        </p>
                    </div>
                    <div class="h-8 w-px bg-slate-200"></div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Correo</p>
                        <p class="mt-0.5 inline-flex items-center gap-1 text-sm font-semibold {{ auth()->user()->email_verified_at ? 'text-emerald-600' : 'text-amber-600' }}">
                            <span class="material-symbols-outlined text-[16px]">{{ auth()->user()->email_verified_at ? 'verified' : 'pending' }}</span>
                            {{ auth()->user()->email_verified_at ? 'Verificado' : 'Sin verificar' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Columnas: en pantallas grandes los formularios comparten la fila -->
    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2 xl:gap-8">
        <!-- Información personal -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-white px-6 py-5 sm:px-8">
                <h3 class="text-base font-bold text-slate-900">Información personal</h3>
                <p class="mt-1 text-[13px] text-slate-500">Actualiza tus datos de contacto básicos.</p>
            </div>

            <form wire:submit="actualizarPerfil">
                <div class="space-y-5 px-6 py-6 sm:px-8">
                    <div class="space-y-2">
                        <label for="perfil-nombre" class="block text-[13px] font-semibold text-slate-700">Nombre completo <span class="text-red-500">*</span></label>
                        <input id="perfil-nombre" type="text" wire:model="nombre" autocomplete="name" class="w-full rounded-xl border border-slate-200/70 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition-all focus:border-sovereign-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-sovereign-blue/20">
                        <x-input-error :messages="$errors->get('nombre')" class="mt-2 text-xs" />
                    </div>

                    <div class="space-y-2">
                        <label for="perfil-email" class="block text-[13px] font-semibold text-slate-700">Correo electrónico <span class="text-red-500">*</span></label>
                        <input id="perfil-email" type="email" wire:model="email" autocomplete="email" class="w-full rounded-xl border border-slate-200/70 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition-all focus:border-sovereign-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-sovereign-blue/20">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 bg-slate-50/50 px-6 py-4 sm:px-8">
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-sovereign-blue hover:shadow active:scale-[0.98]">
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>

        <!-- Contraseña -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-white px-6 py-5 sm:px-8">
                <h3 class="text-base font-bold text-slate-900">Seguridad y Contraseña</h3>
                <p class="mt-1 text-[13px] text-slate-500">Usa una contraseña larga y aleatoria para mantener tu cuenta segura.</p>
            </div>

            <form wire:submit="actualizarPassword">
                <div class="space-y-5 px-6 py-6 sm:px-8">
                    <div class="space-y-2">
                        <label for="perfil-password-actual" class="block text-[13px] font-semibold text-slate-700">Contraseña actual</label>
                        <input id="perfil-password-actual" type="password" wire:model="password_actual" autocomplete="current-password" class="w-full rounded-xl border border-slate-200/70 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition-all placeholder:text-slate-400 focus:border-sovereign-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-sovereign-blue/20" placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password_actual')" class="mt-2 text-xs" />
                    </div>

                    <div class="my-2 h-px w-full bg-slate-100"></div>

                    <div class="space-y-2">
                        <label for="perfil-password-nueva" class="block text-[13px] font-semibold text-slate-700">Nueva contraseña</label>
                        <input id="perfil-password-nueva" type="password" wire:model="password_nueva" autocomplete="new-password" class="w-full rounded-xl border border-slate-200/70 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition-all placeholder:text-slate-400 focus:border-sovereign-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-sovereign-blue/20" placeholder="Mínimo 8 caracteres">
                        <x-input-error :messages="$errors->get('password_nueva')" class="mt-2 text-xs" />
                    </div>

                    <div class="space-y-2">
                        <label for="perfil-password-confirmar" class="block text-[13px] font-semibold text-slate-700">Confirmar contraseña</label>
                        <input id="perfil-password-confirmar" type="password" wire:model="password_nueva_confirmation" autocomplete="new-password" class="w-full rounded-xl border border-slate-200/70 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition-all placeholder:text-slate-400 focus:border-sovereign-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-sovereign-blue/20" placeholder="Repite la contraseña">
                        <x-input-error :messages="$errors->get('password_nueva_confirmation')" class="mt-2 text-xs" />
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 bg-slate-50/50 px-6 py-4 sm:px-8">
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-all hover:bg-slate-50 hover:text-slate-900 active:scale-[0.98]">
                        Actualizar contraseña
                    </button>
                </div>
            </form>
        </div>

        <!-- Zona de peligro: ocupa toda la fila -->
        <div class="overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm lg:col-span-2">
            <div class="border-b border-red-100 bg-red-50/30 px-6 py-5 sm:px-8">
                <h3 class="text-base font-bold text-red-700">Zona de peligro</h3>
                <p class="mt-1 text-[13px] text-red-600/80">Al eliminar tu cuenta se borrarán permanentemente todos tus datos.</p>
            </div>

            <div class="flex flex-col gap-4 bg-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <div class="max-w-xl text-sm text-slate-600">
                    Una vez eliminada la cuenta, no habrá forma de recuperar tu acceso, facturas ni configuraciones.
                </div>
                <button type="button"
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'confirmar-eliminacion')"
                    class="inline-flex w-full items-center justify-center rounded-xl border border-red-100 bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-600 transition-all hover:border-red-600 hover:bg-red-600 hover:text-white active:scale-[0.98] sm:w-auto">
                    Eliminar mi cuenta
                </button>
            </div>
        </div>
    </div>

    <!-- Modal confirmar eliminación -->
    <x-modal name="confirmar-eliminacion" maxWidth="md" focusable>
        <form wire:submit="eliminarCuenta" class="p-6 sm:p-8">
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100">
                    <span class="material-symbols-outlined text-[28px] text-red-600">warning</span>
                </div>
                <div class="pt-1">
                    <h2 class="text-lg font-bold text-slate-900">Eliminar cuenta</h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-500">Esta acción es irreversible. Por favor, escribe tu contraseña para confirmar que deseas eliminar tu cuenta de forma permanente.</p>
                </div>
            </div>

            <div class="mt-6">
                <input type="password" wire:model="password_eliminar" placeholder="Tu contraseña actual" autocomplete="current-password"
                    class="w-full rounded-xl border border-slate-200/70 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all placeholder:text-slate-400 focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-500/20">
                <x-input-error :messages="$errors->get('password_eliminar')" class="mt-2 text-xs" />
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')"
                    class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 active:scale-[0.98]">
                    Cancelar
                </button>
                <button type="submit"
                    class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-red-700 active:scale-[0.98]">
                    Sí, eliminar cuenta
                </button>
            </div>
        </form>
    </x-modal>
</div>
