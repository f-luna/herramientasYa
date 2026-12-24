<div x-data="uuidGenerator()" class="mx-auto max-w-3xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Generador de UUID</h2>
        <p class="mt-1 text-sm text-stone-500">Genera identificadores UUID v4 aleatorios en lote y cópialos al instante.</p>
    </div>

    <div class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid gap-4 sm:grid-cols-[10rem_minmax(0,1fr)] sm:items-end">
            <div>
                <label for="uuid-count" class="field-label">Cantidad</label>
                <input id="uuid-count" type="number" min="1" max="100" step="1" x-model="count" x-on:input.debounce.300ms="generate()" class="field-input font-mono text-lg">
            </div>
            <div class="flex flex-wrap items-center gap-4 pb-1">
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-stone-700">
                    <input type="checkbox" x-model="uppercase" x-on:change="generate()" class="h-4 w-4 rounded border-stone-300 text-amber-500 focus:ring-amber-400">
                    Mayúsculas
                </label>
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-stone-700">
                    <input type="checkbox" x-model="noHyphens" x-on:change="generate()" class="h-4 w-4 rounded border-stone-300 text-amber-500 focus:ring-amber-400">
                    Sin guiones
                </label>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap gap-3">
            <button type="button" class="btn-dark" x-on:click="generate()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Generar UUID</button>
            <button type="button" class="btn-ghost" x-on:click="copyAll()" x-bind:disabled="output.length === 0" x-text="copied === 'all' ? 'Copiados' : 'Copiar todos'"></button>
        </div>
    </div>

    <div class="mt-5 rounded-2xl bg-stone-950 p-5 text-stone-100 shadow-lg sm:p-6">
        <div class="flex items-center justify-between gap-2">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">UUID generados</p>
            <span class="rounded-full border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-300" x-text="output.length + (output.length === 1 ? ' UUID' : ' UUIDs')"></span>
        </div>

        <div class="mt-4 space-y-2">
            <template x-for="(value, index) in output" :key="value">
                <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.03] px-3 py-2.5">
                    <span class="w-6 shrink-0 text-right font-mono text-xs text-stone-500" x-text="index + 1"></span>
                    <code class="min-w-0 flex-1 break-all font-mono text-xs text-white sm:text-sm" x-text="value"></code>
                    <button type="button" class="shrink-0 rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-200 transition hover:bg-white/10" x-on:click="copy(value)" x-text="copied === value ? 'Copiado' : 'Copiar'"></button>
                </div>
            </template>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        Los UUID se generan con la API criptográfica de tu navegador y no se guardan.
    </p>
</div>
