<div x-data="readingTimeCalculator()" class="mx-auto max-w-4xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de tiempo de lectura</h2>
            <p class="mt-1 text-sm text-stone-500">Estima cuánto tardas en leer un texto según su número de palabras y tu velocidad.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="space-y-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <label for="reading-text" class="field-label">Texto para leer</label>
                <textarea id="reading-text" rows="12" x-model="text" placeholder="Pega aquí el texto que quieres analizar..." class="field-input min-h-[17rem] resize-y leading-6"></textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-[10rem_minmax(0,1fr)] sm:items-end">
                <div>
                    <label for="reading-wpm" class="field-label">Velocidad (palabras/min)</label>
                    <input id="reading-wpm" type="number" min="50" max="1000" step="1" x-model="wpm" class="field-input font-mono">
                </div>
                <div class="flex flex-wrap gap-2 pb-1">
                    <button type="button" class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="wpm = '150'">Lenta 150</button>
                    <button type="button" class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="wpm = '200'">Media 200</button>
                    <button type="button" class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="wpm = '250'">Rápida 250</button>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
                <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
                <div class="relative">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Tiempo de lectura</p>

                    <template x-if="result.error">
                        <p class="mt-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200" x-text="result.error"></p>
                    </template>

                    <template x-if="! result.error">
                        <div>
                            <p class="mt-3 text-4xl font-semibold tracking-tight text-amber-300" x-text="result.formatted">0 s</p>
                            <p class="mt-2 text-sm text-stone-400" x-text="num(result.minutes) + ' minutos estimados'"></p>
                        </div>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl border border-stone-200/80 bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-medium text-stone-400">Palabras</p>
                    <p class="mt-1 font-mono text-xl font-semibold text-stone-900" x-text="result.words"></p>
                </div>
                <div class="rounded-2xl border border-stone-200/80 bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-medium text-stone-400">Caracteres</p>
                    <p class="mt-1 font-mono text-xl font-semibold text-stone-900" x-text="result.characters"></p>
                </div>
                <div class="rounded-2xl border border-stone-200/80 bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-medium text-stone-400">Sin espacios</p>
                    <p class="mt-1 font-mono text-xl font-semibold text-stone-900" x-text="result.charactersNoSpaces"></p>
                </div>
                <div class="rounded-2xl border border-stone-200/80 bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-medium text-stone-400">Oraciones</p>
                    <p class="mt-1 font-mono text-xl font-semibold text-stone-900" x-text="result.sentences"></p>
                </div>
                <div class="col-span-2 rounded-2xl border border-stone-200/80 bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-medium text-stone-400">Párrafos</p>
                    <p class="mt-1 font-mono text-xl font-semibold text-stone-900" x-text="result.paragraphs"></p>
                </div>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        El cálculo se realiza en tu navegador y no se guarda el texto.
    </p>
</div>
