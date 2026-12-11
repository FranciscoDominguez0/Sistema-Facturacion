<div class="w-full space-y-6">
    @section('breadcrumbs')
        <x-breadcrumbs :links="[
            ['title' => 'Gastos', 'url' => route('gastos')],
            ['title' => $gasto ? 'Editar Gasto' : 'Nuevo Gasto']
        ]" />
    @endsection

    <!-- Encabezado de página -->
    <div class="pb-5 border-b border-slate-200">
        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $gasto ? 'Editar Gasto' : 'Nuevo Gasto' }}</h2>
        <p class="text-slate-500 text-sm mt-1">
            {{ $gasto ? 'Modifica los datos del gasto y guarda los cambios.' : 'Registra un egreso del negocio.' }}
        </p>
    </div>

    <form wire:submit="guardar" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Columna principal: detalle y clasificación -->
            <section class="lg:col-span-8 bg-white border border-slate-200 rounded-xl p-6 space-y-5">
                <div class="pb-4 border-b border-slate-100">
                    <h3 class="text-base font-semibold text-slate-900">Detalle del gasto</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Concepto -->
                    <div class="sm:col-span-2">
                        <label for="concepto" class="block text-sm font-semibold text-slate-700 mb-1.5">Concepto <span class="text-red-500">*</span></label>
                        <input type="text" id="concepto" wire:model="form.concepto"
                            class="w-full bg-white border @error('form.concepto') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-slate-200 focus:border-sovereign-blue focus:ring-sovereign-blue @enderror rounded-lg px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-1 transition-colors">
                        @error('form.concepto')
                            <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Categoría -->
                    <div>
                        <label for="categoria" class="block text-sm font-semibold text-slate-700 mb-1.5">Categoría <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="categoria" wire:model="form.categoria"
                                class="w-full appearance-none bg-white bg-none border @error('form.categoria') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-slate-200 focus:border-sovereign-blue focus:ring-sovereign-blue @enderror rounded-lg pl-4 pr-10 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-1 transition-colors cursor-pointer">
                                <option value="">Selecciona una categoría...</option>
                                @foreach(config('gastos.categorias') as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                        </div>
                        @error('form.categoria')
                            <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Comprobante -->
                    <div>
                        <label for="comprobante" class="block text-sm font-semibold text-slate-700 mb-1.5">Comprobante</label>
                        <input type="text" id="comprobante" wire:model="form.comprobante"
                            class="w-full bg-white border @error('form.comprobante') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-slate-200 focus:border-sovereign-blue focus:ring-sovereign-blue @enderror rounded-lg px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-1 transition-colors" placeholder="N° de comprobante / referencia">
                        @error('form.comprobante')
                            <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </section>

            <!-- Columna lateral: monto y fecha -->
            <section class="lg:col-span-4 bg-white border border-slate-200 rounded-xl p-6 space-y-5">
                <div class="pb-4 border-b border-slate-100">
                    <h3 class="text-base font-semibold text-slate-900">Importe y fecha</h3>
                </div>

                <!-- Monto -->
                <div>
                    <label for="monto" class="block text-sm font-semibold text-slate-700 mb-1.5">Monto <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-medium">$</span>
                        <x-precio-input id="monto" wire:model="form.monto" class="pl-8 shadow-none @error('form.monto') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror" placeholder="0,00" />
                    </div>
                    @error('form.monto')
                        <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                    @enderror
                </div>

                <!-- Fecha -->
                <div>
                    <label for="fecha" class="block text-sm font-semibold text-slate-700 mb-1.5">Fecha <span class="text-red-500">*</span></label>
                    <input type="date" id="fecha" wire:model="form.fecha"
                        class="w-full bg-white border @error('form.fecha') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-slate-200 focus:border-sovereign-blue focus:ring-sovereign-blue @enderror rounded-lg px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-1 transition-colors">
                    @error('form.fecha')
                        <span class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</span>
                    @enderror
                </div>
            </section>
        </div>

        <!-- Acciones finales -->
        <div class="pt-5 border-t border-slate-200 flex items-center justify-end gap-3">
            <a href="{{ route('gastos') }}" wire:navigate
                class="px-5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                Cancelar
            </a>
            <button type="submit"
                class="px-5 py-2.5 bg-sovereign-blue text-white rounded-lg text-sm font-medium hover:bg-opacity-90 transition-colors flex items-center gap-2"
                wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="guardar" class="material-symbols-outlined text-[18px]">save</span>
                <span wire:loading wire:target="guardar" class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span>
                {{ $gasto ? 'Actualizar Gasto' : 'Guardar Gasto' }}
            </button>
        </div>
    </form>
</div>
