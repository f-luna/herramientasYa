<div x-data="installmentCalculator()" class="mx-auto max-w-5xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de cuotas</h2>
            <p class="mt-1 text-sm text-stone-500">Distribuye un pago en cuotas iguales con pago inicial e interés opcional.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_21rem]">
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="installment-total" class="field-label">Monto total</label>
                    <input id="installment-total" type="text" inputmode="decimal" data-number-format x-model="total" class="field-input font-mono text-lg" autocomplete="off">
                </div>
                <div>
                    <label for="installment-down" class="field-label">Pago inicial (opcional)</label>
                    <input id="installment-down" type="text" inputmode="decimal" data-number-format x-model="downPayment" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="installment-rate" class="field-label">Tasa anual (%)</label>
                    <input id="installment-rate" type="text" inputmode="decimal" data-number-format x-model="annualRate" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="installment-count" class="field-label">Número de cuotas</label>
                    <input id="installment-count" type="number" min="1" max="1200" step="1" x-model="installments" class="field-input font-mono">
                </div>
            </div>
            <p class="mt-4 text-xs leading-5 text-stone-500">Si la tasa es 0 %, las cuotas son iguales salvo un ajuste de centavos en la última. Con interés se usa cuota fija mensual.</p>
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
                        <p class="mt-3 text-xs font-medium text-stone-400">Cuota mensual</p>
                        <p class="mt-1 text-4xl font-semibold tracking-tight text-amber-300" x-text="money(result.installmentAmount)"></p>
                        <div class="mt-5 grid gap-3">
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Monto financiado</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.financedAmount)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Total a pagar</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.totalPaid)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Intereses</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.totalInterest)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div x-show="! result.error && result.schedule.length > 0" class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-400">Calendario de pagos</h3>
        <div class="mt-4 max-h-96 overflow-auto rounded-xl border border-stone-100">
            <table class="w-full min-w-[32rem] text-left text-sm">
                <thead class="sticky top-0 bg-stone-50 text-xs uppercase tracking-wide text-stone-400">
                    <tr>
                        <th class="px-4 py-2.5 font-semibold">Cuota</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Pago</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Interés</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Capital</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Saldo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-mono text-xs tabular-nums text-stone-700">
                    <template x-for="row in result.schedule" :key="row.number">
                        <tr>
                            <td class="px-4 py-2.5 font-sans font-semibold text-stone-900" x-text="row.number"></td>
                            <td class="px-4 py-2.5 text-right" x-text="money(row.payment)"></td>
                            <td class="px-4 py-2.5 text-right" x-text="money(row.interest)"></td>
                            <td class="px-4 py-2.5 text-right" x-text="money(row.principal)"></td>
                            <td class="px-4 py-2.5 text-right font-semibold text-stone-900" x-text="money(row.balance)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        Cálculo estimado en tu navegador. No incluye comisiones ni seguros; no se guardan los datos.
    </p>
</div>
