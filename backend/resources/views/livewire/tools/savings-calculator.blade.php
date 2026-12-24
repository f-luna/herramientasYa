<div x-data="savingsCalculator()" class="mx-auto max-w-5xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de ahorro</h2>
            <p class="mt-1 text-sm text-stone-500">Proyecta tu meta de ahorro o calcula cuánto necesitas aportar cada mes.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 flex flex-wrap gap-2 rounded-2xl bg-stone-100 p-1.5 sm:inline-flex">
        <button type="button" class="rounded-xl px-4 py-2 text-sm font-semibold transition" x-bind:class="mode === 'project' ? 'bg-white text-stone-950 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/60'" x-on:click="mode = 'project'">Proyectar ahorro</button>
        <button type="button" class="rounded-xl px-4 py-2 text-sm font-semibold transition" x-bind:class="mode === 'goal' ? 'bg-white text-stone-950 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/60'" x-on:click="mode = 'goal'">Calcular aporte mensual</button>
    </div>

    <div class="mt-4 grid gap-5 lg:grid-cols-[minmax(0,1fr)_21rem]">
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="savings-initial" class="field-label">Ahorro inicial</label>
                    <input id="savings-initial" type="text" inputmode="decimal" data-number-format x-model="initial" class="field-input font-mono" autocomplete="off">
                </div>
                <div x-show="mode === 'project'">
                    <label for="savings-monthly" class="field-label">Ahorro mensual</label>
                    <input id="savings-monthly" type="text" inputmode="decimal" data-number-format x-model="monthlyContribution" class="field-input font-mono" autocomplete="off">
                </div>
                <div x-show="mode === 'goal'">
                    <label for="savings-target" class="field-label">Meta de ahorro</label>
                    <input id="savings-target" type="text" inputmode="decimal" data-number-format x-model="target" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="savings-rate" class="field-label">Tasa anual (%)</label>
                    <input id="savings-rate" type="text" inputmode="decimal" data-number-format x-model="annualRate" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="savings-years" class="field-label">Plazo (años)</label>
                    <input id="savings-years" type="text" inputmode="decimal" data-number-format x-model="years" class="field-input font-mono" autocomplete="off">
                </div>
            </div>
            <p class="mt-4 text-xs leading-5 text-stone-500">La tasa se aplica con capitalización mensual. En el modo de meta, el aporte se calcula para alcanzarla al final del plazo.</p>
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
                        <template x-if="mode === 'project'">
                            <div>
                                <p class="mt-3 text-xs font-medium text-stone-400">Saldo proyectado</p>
                                <p class="mt-1 text-4xl font-semibold tracking-tight text-amber-300" x-text="money(result.finalBalance)"></p>
                            </div>
                        </template>
                        <template x-if="mode === 'goal'">
                            <div>
                                <p class="mt-3 text-xs font-medium text-stone-400">Aporte mensual necesario</p>
                                <p class="mt-1 text-4xl font-semibold tracking-tight text-amber-300" x-text="money(result.requiredMonthly)"></p>
                            </div>
                        </template>

                        <div class="mt-5 grid gap-3">
                            <div x-show="mode === 'goal'" class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Meta</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.target)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Saldo final estimado</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.finalBalance)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Total aportado</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.totalInvested)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Intereses ganados</span>
                                <span class="font-mono font-semibold text-emerald-300" x-text="money(result.interestEarned)"></span>
                            </div>
                        </div>

                        <p x-show="mode === 'goal' && result.requiredMonthly === 0" class="mt-4 rounded-xl bg-emerald-400/10 px-4 py-3 text-xs text-emerald-200">Con tu ahorro inicial y la tasa indicada ya alcanzas la meta sin aportes extra.</p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div x-show="! result.error && result.schedule.length > 0" class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-400">Proyección por periodo</h3>
        <div class="mt-4 max-h-96 overflow-auto rounded-xl border border-stone-100">
            <table class="w-full min-w-[32rem] text-left text-sm">
                <thead class="sticky top-0 bg-stone-50 text-xs uppercase tracking-wide text-stone-400">
                    <tr>
                        <th class="px-4 py-2.5 font-semibold">Periodo</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Saldo</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Aportado</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Interés</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-mono text-xs tabular-nums text-stone-700">
                    <template x-for="row in result.schedule" :key="row.month">
                        <tr>
                            <td class="px-4 py-2.5 font-sans font-semibold text-stone-900" x-text="row.label"></td>
                            <td class="px-4 py-2.5 text-right font-semibold text-stone-900" x-text="money(row.balance)"></td>
                            <td class="px-4 py-2.5 text-right" x-text="money(row.invested)"></td>
                            <td class="px-4 py-2.5 text-right text-emerald-700" x-text="money(row.interest)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        Proyección estimada en tu navegador. No considera inflación ni impuestos; no se guardan los datos.
    </p>
</div>
