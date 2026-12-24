<div x-data="profitabilityCalculator()" class="mx-auto max-w-4xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de rentabilidad</h2>
            <p class="mt-1 text-sm text-stone-500">Calcula la ganancia, el margen y el retorno sobre la inversión o el costo.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 md:grid-cols-2">
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="space-y-4">
                <div>
                    <label for="profit-cost" class="field-label">Costo o inversión inicial</label>
                    <input id="profit-cost" type="text" inputmode="decimal" data-number-format x-model="cost" class="field-input font-mono text-lg" autocomplete="off">
                </div>
                <div>
                    <label for="profit-revenue" class="field-label">Ingreso o valor final</label>
                    <input id="profit-revenue" type="text" inputmode="decimal" data-number-format x-model="revenue" class="field-input font-mono text-lg" autocomplete="off">
                </div>
            </div>
            <p class="mt-4 text-xs leading-5 text-stone-500">Puedes usarla para un producto (costo vs precio de venta) o para una inversión (aporte inicial vs valor final).</p>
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
                        <p class="mt-3 text-xs font-medium text-stone-400">Ganancia neta</p>
                        <p class="mt-1 text-4xl font-semibold tracking-tight" x-bind:class="result.profit >= 0 ? 'text-emerald-300' : 'text-rose-300'" x-text="money(result.profit)"></p>
                        <div class="mt-5 grid gap-3">
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Rentabilidad sobre costo</span>
                                <span class="font-mono font-semibold text-white" x-text="percent(result.roi)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Margen sobre ingreso</span>
                                <span class="font-mono font-semibold text-white" x-text="percent(result.margin)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-3 text-xs">
                                <span class="text-stone-400" x-text="money(result.cost) + ' → ' + money(result.revenue)"></span>
                                <span class="rounded-full border border-white/10 bg-white/5 px-2 py-0.5 font-semibold text-stone-300" x-text="result.profit >= 0 ? 'Ganancia' : 'Pérdida'"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        La rentabilidad se calcula en tu navegador y no se guardan los datos.
    </p>
</div>
