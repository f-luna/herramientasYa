<div x-data="tipCalculator()" class="mx-auto max-w-4xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de propinas</h2>
            <p class="mt-1 text-sm text-stone-500">Calcula la propina, el total y divide la cuenta entre varias personas.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 md:grid-cols-2">
        <div class="space-y-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <label for="tip-bill" class="field-label">Monto de la cuenta</label>
                <input id="tip-bill" type="text" inputmode="decimal" data-number-format x-model="bill" class="field-input font-mono text-lg" autocomplete="off">
            </div>

            <div>
                <label for="tip-percent" class="field-label">Propina (%)</label>
                <input id="tip-percent" type="text" inputmode="decimal" data-number-format x-model="tipPercent" class="field-input font-mono" autocomplete="off">
                <div class="mt-2 flex flex-wrap gap-2">
                    <template x-for="preset in [10, 15, 20, 25]" :key="preset">
                        <button type="button" class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="setTip(preset)" x-text="preset + ' %'"></button>
                    </template>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 sm:items-end">
                <div>
                    <label for="tip-people" class="field-label">Personas</label>
                    <input id="tip-people" type="number" min="1" max="1000" step="1" x-model="people" class="field-input font-mono">
                </div>
                <label class="inline-flex cursor-pointer items-center gap-2 pb-3 text-sm font-medium text-stone-700">
                    <input type="checkbox" x-model="roundUp" class="h-4 w-4 rounded border-stone-300 text-amber-500 focus:ring-amber-400">
                    Redondear el total al siguiente entero
                </label>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
            <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Resultado</p>

                <template x-if="result.error">
                    <p class="mt-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200" x-text="result.error"></p>
                </template>

                <template x-if="! result.error">
                    <div>
                        <p class="mt-3 text-xs font-medium text-stone-400">Total por persona</p>
                        <p class="mt-1 text-4xl font-semibold tracking-tight text-amber-300" x-text="money(result.totalPerPerson)"></p>
                        <div class="mt-5 grid gap-3">
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Cuenta</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.bill)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Propina</span>
                                <span class="font-mono font-semibold text-emerald-300" x-text="money(result.tip)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Total con propina</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.total)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Propina por persona</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.tipPerPerson)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        El cálculo se realiza en tu navegador y no se guardan los datos.
    </p>
</div>
