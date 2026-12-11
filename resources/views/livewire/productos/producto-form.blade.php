<div class="w-full space-y-6">
    @section('breadcrumbs')
        <x-breadcrumbs :links="[
            ['title' => 'Productos', 'url' => route('productos.index')],
            ['title' => $isEdit ? 'Editar Producto' : 'Nuevo Producto']
        ]" />
    @endsection

    <!-- Encabezado de página -->
    <div class="pb-5 border-b border-slate-200">
        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $isEdit ? 'Editar Producto' : 'Nuevo Producto' }}</h2>
        <p class="text-slate-500 text-sm mt-1">
            {{ $isEdit ? 'Actualiza la información del producto o servicio.' : 'Agrega un nuevo producto o servicio a tu inventario.' }}
        </p>
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Columna principal: datos generales, precio e impuestos -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Información general -->
                <section class="bg-white border border-slate-200 rounded-xl p-6 space-y-5">
                    <div class="pb-4 border-b border-slate-100">
                        <h3 class="text-base font-semibold text-slate-900">Información general</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Nombre -->
                        <div class="sm:col-span-2">
                            <label for="nombre" class="block text-sm font-semibold text-slate-700 mb-1.5">Nombre <span class="text-red-500">*</span></label>
                            <input type="text" id="nombre" wire:model="form.nombre"
                                class="w-full bg-white border @error('form.nombre') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-slate-200 focus:border-sovereign-blue focus:ring-sovereign-blue @enderror rounded-lg px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-1 transition-colors">
                            @error('form.nombre')
                                <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Código -->
                        <div>
                            <label for="codigo" class="block text-sm font-semibold text-slate-700 mb-1.5">Código / SKU</label>
                            <input type="text" id="codigo" wire:model="form.codigo"
                                class="w-full bg-white border @error('form.codigo') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-slate-200 focus:border-sovereign-blue focus:ring-sovereign-blue @enderror rounded-lg px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-1 transition-colors">
                            @error('form.codigo')
                                <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tipo -->
                        <div>
                            <label for="tipo" class="block text-sm font-semibold text-slate-700 mb-1.5">Tipo <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select id="tipo" wire:model="form.tipo"
                                    class="w-full appearance-none bg-white bg-none border @error('form.tipo') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-slate-200 focus:border-sovereign-blue focus:ring-sovereign-blue @enderror rounded-lg pl-4 pr-10 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-1 transition-colors cursor-pointer">
                                    <option value="producto">Producto</option>
                                    <option value="servicio">Servicio</option>
                                </select>
                                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                            </div>
                            @error('form.tipo')
                                <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Descripción -->
                        <div class="sm:col-span-2">
                            <label for="descripcion" class="block text-sm font-semibold text-slate-700 mb-1.5">Descripción</label>
                            <textarea id="descripcion" wire:model="form.descripcion" rows="4"
                                class="w-full bg-white border @error('form.descripcion') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-slate-200 focus:border-sovereign-blue focus:ring-sovereign-blue @enderror rounded-lg px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-1 transition-colors resize-none"></textarea>
                            @error('form.descripcion')
                                <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </section>

                <!-- Precio e impuestos -->
                <section class="bg-white border border-slate-200 rounded-xl p-6 space-y-5">
                    <div class="pb-4 border-b border-slate-100">
                        <h3 class="text-base font-semibold text-slate-900">Precio e impuestos</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <!-- Precio -->
                        <div>
                            <label for="precio" class="block text-sm font-semibold text-slate-700 mb-1.5">Precio <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-medium">$</span>
                                <x-precio-input id="precio" wire:model="form.precio" class="pl-8 shadow-none @error('form.precio') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror" placeholder="0,00" />
                            </div>
                            @error('form.precio')
                                <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Descuento -->
                        <div>
                            <label for="descuento_porcentaje" class="block text-sm font-semibold text-slate-700 mb-1.5">Descuento (%)</label>
                            <input type="number" step="0.01" min="0" max="100" id="descuento_porcentaje" wire:model="form.descuento_porcentaje"
                                class="w-full bg-white border @error('form.descuento_porcentaje') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-slate-200 focus:border-sovereign-blue focus:ring-sovereign-blue @enderror rounded-lg px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-1 transition-colors" placeholder="0">
                            @error('form.descuento_porcentaje')
                                <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Select Impuesto -->
                        <div>
                            <label for="impuesto" class="block text-sm font-semibold text-slate-700 mb-1.5">Impuesto Aplicable</label>
                            <div class="relative">
                                <select id="impuesto" wire:model="form.impuesto_id"
                                    class="w-full appearance-none bg-white bg-none border @error('form.impuesto_id') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-slate-200 focus:border-sovereign-blue focus:ring-sovereign-blue @enderror rounded-lg pl-4 pr-10 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-1 transition-colors cursor-pointer">
                                    <option value="">Seleccione un impuesto...</option>
                                    @foreach($impuestos as $impuesto)
                                        <option value="{{ $impuesto->id }}">{{ number_format($impuesto->porcentaje, 2) }}%</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                            </div>
                            @error('form.impuesto_id')
                                <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </section>
            </div>

            <!-- Columna lateral: imagen y estado -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Imagen del Producto -->
                <section class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
                    <div class="pb-4 border-b border-slate-100">
                        <h3 class="text-base font-semibold text-slate-900">Imagen del Producto</h3>
                    </div>

                    <div class="relative w-full h-56 rounded-xl border border-dashed border-slate-200 bg-slate-50 flex flex-col items-center justify-center overflow-hidden">
                        @if ($imagen)
                            <img src="{{ $imagen->temporaryUrl() }}" alt="Vista previa del producto" class="w-full h-full object-cover">
                        @elseif ($isEdit && $producto->imagen_path)
                            <img src="{{ Storage::url($producto->imagen_path) }}" alt="Imagen del producto" class="w-full h-full object-cover">
                        @else
                            <span class="material-symbols-outlined text-slate-300 text-4xl">image</span>
                            <span class="text-xs text-slate-400 mt-1.5">Sin imagen</span>
                        @endif

                        <div wire:loading wire:target="imagen"
                            class="absolute inset-0 bg-white/80 flex flex-col items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-sovereign-blue text-2xl animate-spin">progress_activity</span>
                            <span class="text-xs font-medium text-slate-600">Cargando vista previa...</span>
                        </div>
                    </div>

                    <div>
                        <input type="file" wire:model="imagen" id="imagen" class="hidden" accept="image/*">
                        <label for="imagen"
                            class="w-full cursor-pointer inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">upload</span>
                            Seleccionar Imagen
                        </label>
                        <p class="text-xs text-slate-500 mt-2 text-center">JPG, PNG, GIF o WEBP. Máximo 2MB.</p>
                        @error('imagen')
                            <span class="mt-1.5 flex items-center justify-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                        @enderror
                    </div>
                </section>

                <!-- Estado Activo -->
                <section class="bg-white border border-slate-200 rounded-xl p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <span class="block text-sm font-semibold text-slate-900 cursor-pointer" wire:click="$toggle('form.activo')">Estado Activo</span>
                            <span class="block text-xs text-slate-500 mt-0.5">¿El ítem está disponible para facturación?</span>
                        </div>
                        <button type="button" wire:click="$toggle('form.activo')"
                            class="relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 {{ $form->activo ? 'bg-emerald-500' : 'bg-slate-200' }}"
                            role="switch" aria-checked="{{ $form->activo ? 'true' : 'false' }}">
                            <span aria-hidden="true"
                                class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $form->activo ? 'translate-x-4' : 'translate-x-0' }}"></span>
                        </button>
                    </div>
                </section>
            </div>
        </div>

        <!-- Acciones finales -->
        <div class="pt-5 border-t border-slate-200 flex items-center justify-end gap-3">
            <a href="{{ route('productos.index') }}" wire:navigate
                class="px-5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                Cancelar
            </a>
            <button type="submit"
                class="px-5 py-2.5 bg-sovereign-blue text-white rounded-lg text-sm font-medium hover:bg-opacity-90 transition-colors flex items-center gap-2"
                wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save" class="material-symbols-outlined text-[18px]">save</span>
                <span wire:loading wire:target="save" class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span>
                {{ $isEdit ? 'Guardar Cambios' : 'Crear Producto' }}
            </button>
        </div>
    </form>
</div>
