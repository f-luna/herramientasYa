<div x-data="netSalaryCalculator()" class="mx-auto max-w-5xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de salario neto</h2>
            <p class="mt-1 text-sm text-stone-500">Estima tu ingreso neto después de impuestos, seguridad social y otras deducciones.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_21rem]">
        <div class="space-y-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="salary-gross" class="field-label">Salario bruto por periodo</label>
                    <input id="salary-gross" type="text" inputmode="decimal" data-number-format x-model="gross" class="field-input font-mono text-lg" autocomplete="off">
                </div>
                <div>
                    <label for="salary-period" class="field-label">Frecuencia de pago</label>
                    <select id="salary-period" x-model="periodsPerYear" class="field-input">
                        <option value="12">Mensual (12 al año)</option>
                        <option value="24">Quincenal (24 al año)</option>
                        <option value="52">Semanal (52 al año)</option>
                        <option value="1">Anual (1 al año)</option>
                    </select>
                </div>
                <div>
                    <label for="salary-tax" class="field-label">Retención / impuesto (%)</label>
                    <input id="salary-tax" type="text" inputmode="decimal" data-number-format x-model="incomeTaxRate" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="salary-social" class="field-label">Seguridad social (%)</label>
                    <input id="salary-social" type="text" inputmode="decimal" data-number-format x-model="socialSecurityRate" class="field-input font-mono" autocomplete="off">
                </div>
                <div class="sm:col-span-2">
                    <label for="salary-other" class="field-label">Otras deducciones fijas por periodo</label>
                    <input id="salary-other" type="text" inputmode="decimal" data-number-format x-model="otherDeductions" class="field-input font-mono" autocomplete="off">
                </div>
            </div>

            <div class="rounded-xl border border-amber-200 bg-amber-50/70 px-4 py-3 text-xs leading-5 text-amber-900">
                Esta es una estimación genérica y configurable. Las retenciones y aportes reales dependen del país, la entidad y tu situación personal; ajusta los porcentajes a tu caso.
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
                        <p class="mt-3 text-xs font-medium text-stone-400">Salario neto por periodo</p>
                        <p class="mt-1 text-4xl font-semibold tracking-tight text-emerald-300" x-text="money(result.netPeriod)"></p>
                        <div class="mt-5 grid gap-3">
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Salario bruto</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.grossPeriod)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Total deducciones</span>
                                <span class="font-mono font-semibold text-rose-300" x-text="money(result.totalDeductions)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Salario neto anual</span>
                                <span class="font-mono font-semibold text-white" x-text="money(result.netAnnual)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                                <span class="text-stone-400">Deducción efectiva</span>
                                <span class="font-mono font-semibold text-white" x-text="percent(result.effectiveDeductionRate)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div x-show="! result.error" class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-400">Desglose de deducciones</h3>
        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl bg-stone-50 px-4 py-3">
                <p class="text-xs font-medium text-stone-500">Retención / impuesto</p>
                <p class="mt-1 font-mono text-base font-semibold text-stone-900" x-text="money(result.incomeTax)"></p>
            </div>
            <div class="rounded-xl bg-stone-50 px-4 py-3">
                <p class="text-xs font-medium text-stone-500">Seguridad social</p>
                <p class="mt-1 font-mono text-base font-semibold text-stone-900" x-text="money(result.socialSecurity)"></p>
            </div>
            <div class="rounded-xl bg-stone-50 px-4 py-3">
                <p class="text-xs font-medium text-stone-500">Otras deducciones</p>
                <p class="mt-1 font-mono text-base font-semibold text-stone-900" x-text="money(result.otherDeductions)"></p>
            </div>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-stone-50 px-4 py-3 text-sm">
            <span class="font-medium text-stone-600">Bruto anual: <span class="font-mono font-semibold text-stone-900" x-text="money(result.grossAnnual)"></span></span>
            <span class="font-medium text-stone-600">Deducciones anuales: <span class="font-mono font-semibold text-rose-700" x-text="money(result.totalDeductionsAnnual)"></span></span>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        Cálculo orientativo en tu navegador. No constituye asesoría fiscal ni laboral; no se guardan los datos.
    </p>
</div>
