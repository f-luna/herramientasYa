<div x-data="imageCropper()">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Recorta imágenes</h2>
        <p class="mt-1 text-sm text-stone-500">Arrastra sobre la imagen para seleccionar la zona que quieres conservar.</p>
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
        <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Selecciona la zona</p>
            <div
                class="relative mx-auto mt-3 inline-block max-w-full cursor-crosshair touch-none select-none overflow-hidden rounded-xl"
                x-on:pointerdown="startCrop($event)"
                x-on:pointermove="moveCrop($event)"
                x-on:pointerup="endCrop($event)"
                x-on:pointercancel="endCrop($event)"
            >
                <img :src="sourceUrl" :alt="'Zona de recorte de ' + fileName" class="block max-h-[28rem] w-auto max-w-full" draggable="false">
                <div
                    class="pointer-events-none absolute border-2 border-amber-400 bg-amber-400/15 shadow-[0_0_0_9999px_rgba(28,25,23,0.45)]"
                    x-bind:style="'left:' + (selection.x * 100) + '%; top:' + (selection.y * 100) + '%; width:' + (selection.width * 100) + '%; height:' + (selection.height * 100) + '%'"
                ></div>
            </div>
            <p class="mt-3 text-center text-sm text-stone-500" x-text="'Selección: ' + Math.max(1, Math.round(selection.width * width)) + ' × ' + Math.max(1, Math.round(selection.height * height)) + ' px · Original: ' + width + ' × ' + height + ' px'"></p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="button" class="btn-dark" x-on:click="crop()" x-bind:disabled="processing">Recortar imagen</button>
            <button type="button" class="rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:border-amber-300 hover:text-amber-700" x-on:click="selectAll()">Seleccionar todo</button>
            <button type="button" class="text-sm font-semibold text-stone-500 underline-offset-2 hover:text-stone-800 hover:underline" x-on:click="reset()">Elegir otra imagen</button>
        </div>

        <div x-show="output" x-cloak class="relative overflow-hidden rounded-2xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
            <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Imagen recortada</p>
                    <p class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl" x-text="output ? output.width + ' × ' + output.height + ' px' : '—'"></p>
                    <p class="mt-1 text-sm text-stone-300" x-text="output ? formatSize(output.size) : ''"></p>
                </div>
                <div class="flex items-center gap-3">
                    <img :src="output?.url" alt="Vista previa recortada" class="h-20 w-auto rounded-lg border border-white/10">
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
