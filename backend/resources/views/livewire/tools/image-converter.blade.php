<div x-data="imageConverter()">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Convierte imágenes</h2>
        <p class="mt-1 text-sm text-stone-500">Convierte entre JPG, PNG y WebP sin perder calidad innecesaria.</p>
    </div>

    <label class="mt-5 flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-stone-300 bg-stone-50 px-6 py-8 text-center transition hover:border-amber-300 hover:bg-amber-50/40">
        <input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" x-on:change="loadFile($event)">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-amber-600 shadow-sm">
            <x-ui.icon name="photo" class="h-6 w-6"/>
        </span>
        <span class="mt-3 text-sm font-semibold text-stone-900" x-text="fileName || 'Selecciona una imagen'"></span>
        <span class="mt-1 text-xs text-stone-500">JPG, PNG o WebP · máximo 20 MB</span>
    </label>

    <p x-show="error" x-cloak x-text="error" class="mt-4 rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700"></p>
    <p x-show="processing" x-cloak class="mt-4 text-sm text-stone-500">Procesando imagen...</p>

    <div x-show="source && ! processing" x-cloak class="mt-6 space-y-5">
        <div class="grid gap-5 sm:grid-cols-[minmax(0,1fr)_16rem]">
            <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Vista previa</p>
                <img :src="sourceUrl" :alt="'Vista previa de ' + fileName" class="mx-auto mt-3 max-h-72 w-auto rounded-xl">
                <p class="mt-3 text-center text-sm text-stone-500" x-text="width + ' × ' + height + ' px · ' + formatSize(originalSize)"></p>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="converter-format" class="field-label">Convertir a</label>
                    <select id="converter-format" x-model="targetFormat" class="field-input">
                        <option value="image/webp">WebP</option>
                        <option value="image/jpeg">JPG</option>
                        <option value="image/png">PNG</option>
                    </select>
                </div>
                <div x-show="targetFormat !== 'image/png'">
                    <label for="converter-quality" class="field-label">Calidad</label>
                    <input id="converter-quality" type="range" min="0.1" max="1" step="0.05" x-model.number="quality" class="w-full accent-amber-500">
                    <p class="mt-1 text-xs text-stone-500" x-text="Math.round(quality * 100) + '%'"></p>
                </div>
                <button type="button" class="btn-dark w-full" x-on:click="convert()" x-bind:disabled="processing">Convertir imagen</button>
                <button type="button" class="w-full text-sm font-semibold text-stone-500 underline-offset-2 hover:text-stone-800 hover:underline" x-on:click="reset()">Elegir otra imagen</button>
            </div>
        </div>

        <div x-show="output" x-cloak class="relative overflow-hidden rounded-2xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
            <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Imagen convertida</p>
                    <p class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl" x-text="output ? output.filename.split('.').pop().toUpperCase() : '—'"></p>
                    <p class="mt-1 text-sm text-stone-300" x-text="output ? formatSize(output.size) : ''"></p>
                </div>
                <div class="flex items-center gap-3">
                    <img :src="output?.url" alt="Vista previa convertida" class="h-20 w-auto rounded-lg border border-white/10">
                    <button type="button" x-on:click="download()" class="rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-semibold text-stone-950 transition hover:bg-amber-300">Descargar</button>
                </div>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        La imagen se procesa en tu navegador y no se sube a ningún servidor.
    </p>
</div>
