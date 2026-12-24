<div x-data="csvToJson()" class="mx-auto max-w-5xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Conversor CSV a JSON</h2>
            <p class="mt-1 text-sm text-stone-500">Convierte filas CSV en un array JSON, respetando comillas, delimitadores y saltos de línea.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="space-y-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <label for="csv-to-json-input" class="field-label">CSV de entrada</label>
                <textarea id="csv-to-json-input" rows="14" x-model="input" x-on:input.debounce.300ms="convert()" spellcheck="false" placeholder="nombre,edad,ciudad&#10;Ana,30,Madrid&#10;Luis,25,Bogotá" class="field-input min-h-[18rem] resize-y font-mono text-sm leading-6"></textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
                <div>
                    <label for="csv-json-delimiter" class="field-label">Delimitador</label>
                    <select id="csv-json-delimiter" x-model="delimiter" x-on:change="convert()" class="field-input">
                        <option value="auto">Detectar automáticamente</option>
                        <option value=",">Coma (,)</option>
                        <option value=";">Punto y coma (;)</option>
                        <option value="&#9;">Tabulador</option>
                    </select>
                </div>
                <label class="inline-flex cursor-pointer items-center gap-2 pb-3 text-sm font-medium text-stone-700">
                    <input type="checkbox" x-model="inferTypes" x-on:change="convert()" class="h-4 w-4 rounded border-stone-300 text-amber-500 focus:ring-amber-400">
                    Convertir números y booleanos
                </label>
            </div>

            <button type="button" class="btn-dark" x-on:click="convert()"><x-ui.icon name="arrow-right" class="h-4 w-4"/> Convertir a JSON</button>
        </div>

        <div class="rounded-2xl bg-stone-950 p-5 text-stone-100 shadow-lg sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">JSON resultante</p>
                <div class="flex items-center gap-2">
                    <span x-show="output && ! error" class="rounded-full border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-300" x-text="rowCount + (rowCount === 1 ? ' fila' : ' filas')"></span>
                    <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-200 transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40" x-on:click="copy()" x-bind:disabled="! output || !! error" x-text="copied ? 'Copiado' : 'Copiar'"></button>
                    <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-200 transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40" x-on:click="download()" x-bind:disabled="! output || !! error">Descargar</button>
                </div>
            </div>

            <p x-show="error" x-cloak x-text="error" class="mt-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200"></p>

            <template x-if="! error && ! output">
                <div class="mt-6 flex flex-col items-center justify-center rounded-xl border border-dashed border-white/15 px-6 py-10 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/5 text-amber-300"><x-ui.icon name="code-bracket" class="h-6 w-6"/></span>
                    <p class="mt-4 text-sm font-semibold text-white">El JSON aparecerá aquí</p>
                    <p class="mt-1.5 text-xs text-stone-400">Pega un CSV con cabecera para convertirlo.</p>
                </div>
            </template>

            <pre x-show="output && ! error" x-cloak x-text="output" class="mt-4 max-h-[30rem] overflow-auto whitespace-pre-wrap break-words rounded-xl border border-white/10 bg-white/[0.03] p-4 font-mono text-xs leading-6 text-stone-200"></pre>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        La conversión se realiza en tu navegador y no se guardan los datos.
    </p>
</div>
