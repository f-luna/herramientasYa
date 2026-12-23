<div x-data="pdfToImages()">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Convierte un PDF en imágenes</h2>
        <p class="mt-1 text-sm text-stone-500">Convierte cada página en JPG o PNG y descárgala por separado o en un ZIP.</p>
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
    <p x-show="processing" x-cloak class="mt-4 text-sm text-stone-500" x-text="progress || 'Convirtiendo PDF...'"></p>

    <div x-show="fileName && ! processing" x-cloak class="mt-6 space-y-5">
        <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Documento</p>
            <p class="mt-2 text-sm font-semibold text-stone-900" x-text="fileName"></p>
            <p class="mt-1 text-sm text-stone-500" x-text="pageCount + (pageCount === 1 ? ' página' : ' páginas') + ' · ' + formatSize(fileSize)"></p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="pdf-images-format" class="field-label">Formato</label>
                <select id="pdf-images-format" x-model="format" class="field-input">
                    <option value="png">PNG</option>
                    <option value="jpg">JPG</option>
                </select>
            </div>
            <div>
                <label for="pdf-images-dpi" class="field-label">Resolución</label>
                <select id="pdf-images-dpi" x-model.number="dpi" class="field-input">
                    <option value="72">72 DPI (borrador)</option>
                    <option value="150">150 DPI (recomendada)</option>
                    <option value="300">300 DPI (alta calidad)</option>
                </select>
            </div>
            <div>
                <label for="pdf-images-pages" class="field-label">Páginas (opcional)</label>
                <input id="pdf-images-pages" type="text" x-model="pagesInput" placeholder="Todas, o ej. 1-3, 5" class="field-input">
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="button" class="btn-dark" x-on:click="render()" x-bind:disabled="processing">Convertir a imágenes</button>
            <button type="button" class="w-full text-sm font-semibold text-stone-500 underline-offset-2 hover:text-stone-800 hover:underline sm:w-auto" x-on:click="reset()">Elegir otro PDF</button>
        </div>

        <div x-show="zipOutput" x-cloak class="relative overflow-hidden rounded-2xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
            <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Imágenes generadas</p>
                    <p class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl" x-text="files.length + (files.length === 1 ? ' página' : ' páginas')"></p>
                    <p class="mt-1 text-sm text-stone-300" x-text="zipOutput ? formatSize(zipOutput.size) : ''"></p>
                </div>
                <button type="button" x-on:click="downloadZip()" class="rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-semibold text-stone-950 transition hover:bg-amber-300">Descargar ZIP</button>
            </div>
        </div>

        <div x-show="files.length" x-cloak class="space-y-3">
            <p class="text-sm font-semibold text-stone-700">Vista previa y descargas</p>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="file in files" :key="file.filename">
                    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white">
                        <img :src="file.url" :alt="'Página ' + file.pageNumber" class="h-44 w-full bg-stone-100 object-contain">
                        <div class="flex flex-wrap items-center justify-between gap-3 p-3">
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-stone-900" x-text="'Página ' + file.pageNumber"></p>
                                <p class="text-xs text-stone-500" x-text="formatSize(file.size)"></p>
                            </div>
                            <button type="button" class="rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-semibold text-stone-700 transition hover:border-amber-300 hover:text-amber-700" x-on:click="downloadFile(file)">Descargar</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El PDF se procesa en tu navegador y no se sube a ningún servidor.
    </p>
</div>
