<div x-data="mergePdf()">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Une varios PDF</h2>
        <p class="mt-1 text-sm text-stone-500">Combina dos o más documentos en un solo archivo y ajusta el orden.</p>
    </div>

    <label class="mt-5 flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-stone-300 bg-stone-50 px-6 py-8 text-center transition hover:border-amber-300 hover:bg-amber-50/40">
        <input type="file" accept="application/pdf,.pdf" multiple class="sr-only" x-on:change="addFiles($event)">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-amber-600 shadow-sm">
            <x-ui.icon name="document-text" class="h-6 w-6"/>
        </span>
        <span class="mt-3 text-sm font-semibold text-stone-900">Selecciona los archivos PDF</span>
        <span class="mt-1 text-xs text-stone-500">PDF · máximo 100 MB por archivo · hasta 30 archivos</span>
    </label>

    <p x-show="error" x-cloak x-text="error" class="mt-4 rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700"></p>
    <p x-show="processing" x-cloak class="mt-4 text-sm text-stone-500">Leyendo archivos...</p>

    <div x-show="files.length && ! processing" x-cloak class="mt-6 space-y-4">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-semibold text-stone-700" x-text="files.length + (files.length === 1 ? ' archivo seleccionado' : ' archivos seleccionados')"></p>
            <button type="button" class="text-sm font-semibold text-stone-500 underline-offset-2 hover:text-stone-800 hover:underline" x-on:click="reset()">Limpiar</button>
        </div>

        <ul class="space-y-2">
            <template x-for="(file, index) in files" :key="file.id">
                <li class="flex flex-wrap items-center gap-3 rounded-xl border border-stone-200 bg-white px-4 py-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <x-ui.icon name="document-text" class="h-5 w-5"/>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-stone-900" x-text="file.name"></p>
                        <p class="text-xs text-stone-500" x-text="file.pageCount + (file.pageCount === 1 ? ' página' : ' páginas') + ' · ' + formatSize(file.size)"></p>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button" class="rounded-lg p-2 text-stone-500 transition hover:bg-stone-100 hover:text-stone-900 disabled:cursor-not-allowed disabled:opacity-30" x-on:click="move(index, -1)" x-bind:disabled="index === 0" aria-label="Subir archivo">
                            <x-ui.icon name="chevron-right" class="h-4 w-4 -rotate-90"/>
                        </button>
                        <button type="button" class="rounded-lg p-2 text-stone-500 transition hover:bg-stone-100 hover:text-stone-900 disabled:cursor-not-allowed disabled:opacity-30" x-on:click="move(index, 1)" x-bind:disabled="index === files.length - 1" aria-label="Bajar archivo">
                            <x-ui.icon name="chevron-right" class="h-4 w-4 rotate-90"/>
                        </button>
                        <button type="button" class="rounded-lg p-2 text-stone-500 transition hover:bg-rose-50 hover:text-rose-600" x-on:click="remove(index)" aria-label="Quitar archivo">
                            <x-ui.icon name="trash" class="h-4 w-4"/>
                        </button>
                    </div>
                </li>
            </template>
        </ul>

        <button type="button" class="btn-dark w-full sm:w-auto" x-on:click="merge()" x-bind:disabled="processing || files.length < 2">Unir PDF</button>
    </div>

    <div x-show="output" x-cloak class="relative mt-6 overflow-hidden rounded-2xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
        <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">PDF unido</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl" x-text="output ? output.filename : '—'"></p>
                <p class="mt-1 text-sm text-stone-300" x-text="output ? output.pages + ' páginas · ' + formatSize(output.size) : ''"></p>
            </div>
            <button type="button" x-on:click="download()" class="rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-semibold text-stone-950 transition hover:bg-amber-300">Descargar PDF</button>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        Los PDF se procesan en tu navegador y no se suben a ningún servidor.
    </p>
</div>
