<div x-data="romanNumeralConverter()" class="mx-auto max-w-4xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Conversor de números romanos</h2>
            <p class="mt-1 text-sm text-stone-500">Convierte números decimales a romanos y romanos a decimales del 1 al 3999.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 md:grid-cols-2">
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <label for="roman-decimal" class="field-label">Decimal a romano</label>
            <input id="roman-decimal" type="text" inputmode="numeric" x-model="decimal" placeholder="Ej. 2026" class="field-input font-mono text-lg" autocomplete="off">

            <div class="mt-4 rounded-2xl bg-stone-950 p-5 text-white shadow-lg">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Número romano</p>
                <p x-show="decimalResult.error" x-cloak x-text="decimalResult.error" class="mt-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200"></p>
                <p x-show="! decimalResult.error" class="mt-2 break-all font-mono text-4xl font-semibold tracking-tight text-amber-300" x-text="decimalResult.result || '—'"></p>
            </div>
        </div>

        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <label for="roman-input" class="field-label">Romano a decimal</label>
            <input id="roman-input" type="text" x-model="roman" placeholder="Ej. MMXXVI" class="field-input font-mono text-lg uppercase" autocomplete="off">

            <div class="mt-4 rounded-2xl bg-stone-950 p-5 text-white shadow-lg">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Número decimal</p>
                <p x-show="romanResult.error" x-cloak x-text="romanResult.error" class="mt-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200"></p>
                <p x-show="! romanResult.error" class="mt-2 font-mono text-4xl font-semibold tracking-tight text-amber-300" x-text="romanResult.result || '—'"></p>
            </div>
        </div>
    </div>

    <div class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-400">Valores romanos básicos</h3>
        <div class="mt-4 grid grid-cols-4 gap-2 text-center text-sm sm:grid-cols-7">
            <template x-for="item in [{ symbol: 'I', value: 1 }, { symbol: 'V', value: 5 }, { symbol: 'X', value: 10 }, { symbol: 'L', value: 50 }, { symbol: 'C', value: 100 }, { symbol: 'D', value: 500 }, { symbol: 'M', value: 1000 }]" :key="item.symbol">
                <div class="rounded-xl bg-stone-50 px-2 py-3">
                    <p class="font-mono text-base font-semibold text-stone-900" x-text="item.symbol"></p>
                    <p class="mt-0.5 text-xs text-stone-500" x-text="item.value"></p>
                </div>
            </template>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        La conversión se realiza en tu navegador y no se guardan los números.
    </p>
</div>
