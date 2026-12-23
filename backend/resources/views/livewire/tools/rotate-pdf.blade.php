<div x-data="rotatePdf()">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Rota las páginas de un PDF</h2>
        <p class="mt-1 text-sm text-stone-500">Gira todas las páginas o solo las que indiques.</p>
    </div>

    <label class="mt-5 flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-stone-300 bg-stone-50 px-6 py-8 text-center transition hover:border-amber-300 hover:bg-amber-50/40">
        <input type="file" accept="application/pdf,.pdf" class="sr-only" x-on:change="loadFile($event)">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-amber-600 shadow-sm">
            <x-ui.icon name="document-text" class="h-6 w-6"/>
        </span>
        <span class="mt-3 text-sm font-semibold text-stone-900" x-text="fileName || 'Selecciona un PDF'"></span>
        <span class="mt-1 text-xs text-stone-500">PDF · máximo 100 MB</span>
    </label>

    <p x-show="error" x-cloak x-text="error" class="mt-4 rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700"></p>
    <p x-show="processing" x-cloak class="mt-4 text-sm text-stone-500">Procesando PDF...</p>

    <div x-show="fileName && ! processing" x-cloak class="mt-6 space-y-5">
        <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Documento</p>
            <p class="mt-2 text-sm font-semibold text-stone-900" x-text="fileName"></p>
            <p class="mt-1 text-sm text-stone-500" x-text="pageCount + (pageCount === 1 ? ' página' : ' páginas') + ' · ' + formatSize(fileSize)"></p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="rotate-angle" class="field-label">Giro</label>
                <select id="rotate-angle" x-model.number="angle" class="field-input">
                    <option value="90">90° a la derecha</option>
                    <option value="180">180°</option>
                    <option value="270">90° a la izquierda</option>
                </select>
            </div>
            <div>
                <label for="rotate-pages" class="field-label">Páginas (opcional)</label>
                <input id="rotate-pages" type="text" x-model="pagesInput" placeholder="Todas, o ej. 1-3, 5" class="field-input">
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="button" class="btn-dark" x-on:click="rotate()" x-bind:disabled="processing">Rotar PDF</button>
            <button type="button" class="w-full text-sm font-semibold text-stone-500 underline-offset-2 hover:text-stone-800 hover:underline sm:w-auto" x-on:click="reset()">Elegir otro PDF</button>
        </div>

        <div x-show="output" x-cloak class="relative overflow-hidden rounded-2xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
            <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">PDF rotado</p>
                    <p class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl" x-text="output ? output.filename : '—'"></p>
                    <p class="mt-1 text-sm text-stone-300" x-text="output ? formatSize(output.size) : ''"></p>
                </div>
                <button type="button" x-on:click="download()" class="rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-semibold text-stone-950 transition hover:bg-amber-300">Descargar PDF</button>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El PDF se procesa en tu navegador y no se sube a ningún servidor.
    </p>
</div>
