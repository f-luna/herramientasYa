<div x-data="compoundInterestCalculator()" class="mx-auto max-w-5xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de interés compuesto</h2>
            <p class="mt-1 text-sm text-stone-500">Proyecta el crecimiento de tu capital con aportes mensuales y capitalización configurable.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_21rem]">
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="compound-principal" class="field-label">Capital inicial</label>
                    <input id="compound-principal" type="text" inputmode="decimal" data-number-format x-model="principal" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="compound-contribution" class="field-label">Aporte mensual</label>
                    <input id="compound-contribution" type="text" inputmode="decimal" data-number-format x-model="monthlyContribution" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="compound-rate" class="field-label">Tasa anual (%)</label>
                    <input id="compound-rate" type="text" inputmode="decimal" data-number-format x-model="annualRate" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="compound-years" class="field-label">Plazo (años)</label>
                    <input id="compound-years" type="text" inputmode="decimal" data-number-format x-model="years" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="compound-frequency" class="field-label">Capitalización</label>
                    <select id="compound-frequency" x-model="compoundsPerYear" class="field-input">
                        <option value="1">Anual</option>
                        <option value="2">Semestral</option>
                        <option value="4">Trimestral</option>
                        <option value="12">Mensual</option>
                        <option value="365">Diaria</option>
                    </select>
                </div>
                <div>
                    <label for="compound-timing" class="field-label">Aportes</label>
                    <select id="compound-timing" x-model="timing" class="field-input">
                        <option value="end">Al final del mes</option>
                        <option value="begin">Al inicio del mes</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
            <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Proyección</p>

                <template x-if="result.error">
                    <p class="mt-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200" x-text="result.error"></p>
                </template>

                <template x-if="! result.error">
                    <div>
                        <p class="mt-3 text-xs font-medium text-stone-400">Saldo final</p>
                        <p class="mt-1 text-4xl font-semibold tracking-tight text-amber-300" x-text="money(result.finalBalance)"></p>
                        <div class="mt-5 grid gap-3">
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Total invertido</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.totalInvested)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Intereses ganados</span>
                                <span class="font-mono font-semibold text-emerald-300" x-text="money(result.interestEarned)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Tasa efectiva anual</span>
                                <span class="font-mono font-semibold text-white" x-text="percent(result.effectiveAnnualRatePercent)"></span>
                            </div>
                        </div>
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
        Proyección estimada en tu navegador. No considera inflación, impuestos ni comisiones; no se guardan los datos.
    </p>
</div>
