<div x-data="faviconGenerator()">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Genera tu favicon</h2>
        <p class="mt-1 text-sm text-stone-500">Crea iconos para tu web en varios tamaños y un archivo favicon.ico.</p>
    </div>

    <label class="mt-5 flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-stone-300 bg-stone-50 px-6 py-8 text-center transition hover:border-amber-300 hover:bg-amber-50/40">
        <input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" x-on:change="loadFile($event)">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-amber-600 shadow-sm">
            <x-ui.icon name="photo" class="h-6 w-6"/>
        </span>
        <span class="mt-3 text-sm font-semibold text-stone-900" x-text="fileName || 'Selecciona una imagen'"></span>
        <span class="mt-1 text-xs text-stone-500">JPG, PNG o WebP · máximo 20 MB · se recorta al centro en cuadrado</span>
    </label>

    <p x-show="error" x-cloak x-text="error" class="mt-4 rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700"></p>
    <p x-show="processing" x-cloak class="mt-4 text-sm text-stone-500">Procesando imagen...</p>

    <div x-show="source && ! processing" x-cloak class="mt-6 space-y-5">
        <div class="grid gap-5 sm:grid-cols-[minmax(0,1fr)_16rem]">
            <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Imagen original</p>
                <img :src="sourceUrl" :alt="'Vista previa de ' + fileName" class="mx-auto mt-3 max-h-60 w-auto rounded-xl">
                <p class="mt-3 text-center text-sm text-stone-500" x-text="width + ' × ' + height + ' px'"></p>
            </div>

            <div class="space-y-4">
                <button type="button" class="btn-dark w-full" x-on:click="generate()" x-bind:disabled="processing">Generar iconos</button>
                <button type="button" class="w-full text-sm font-semibold text-stone-500 underline-offset-2 hover:text-stone-800 hover:underline" x-on:click="reset()">Elegir otra imagen</button>
                <p class="text-xs leading-5 text-stone-500">Se generan PNG de 16, 32, 48, 64, 180, 192 y 512 px, además de un <code class="font-mono">favicon.ico</code>.</p>
            </div>
        </div>

        <div x-show="outputs.length > 0" x-cloak class="relative overflow-hidden rounded-2xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
            <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Iconos generados</p>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" x-show="icoBlob" x-on:click="downloadIco()" class="rounded-xl bg-amber-400 px-4 py-2 text-sm font-semibold text-stone-950 transition hover:bg-amber-300">Descargar favicon.ico</button>
                        <button type="button" x-on:click="downloadAll()" class="rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">Descargar todos los PNG</button>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-7">
                    <template x-for="output in outputs" :key="output.size">
                        <div class="flex flex-col items-center rounded-xl border border-white/10 bg-white/5 p-3">
                            <img :src="output.url" :alt="'Favicon ' + output.size + ' px'" class="h-14 w-14 object-contain">
                            <p class="mt-2 text-xs font-semibold" x-text="output.size + ' × ' + output.size"></p>
                            <button type="button" x-on:click="download(output)" class="mt-2 text-xs font-semibold text-amber-300 hover:text-amber-200">Descargar</button>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        La imagen se procesa en tu navegador y no se sube a ningún servidor.
    </p>
</div>
