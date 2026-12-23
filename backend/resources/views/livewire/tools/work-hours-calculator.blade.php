<div x-data="workHoursCalculator()" class="mx-auto max-w-4xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de horas trabajadas</h2>
        <p class="mt-1 text-sm text-stone-500">Suma tus jornadas laborales, descuenta descansos y consulta el total en horas y minutos.</p>
    </div>

    <div class="mt-5 space-y-3">
        <template x-for="(row, index) in rows" :key="row.id">
            <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400" x-text="'Jornada ' + (index + 1)"></p>
                    <button
                        type="button"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-stone-200 text-stone-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600 disabled:cursor-not-allowed disabled:opacity-35"
                        x-on:click="removeRow(index)"
                        x-bind:disabled="rows.length <= 1"
                        aria-label="Eliminar jornada"
                    >
                        <x-ui.icon name="trash" class="h-4 w-4"/>
                    </button>
                </div>

                <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-[9rem_7rem_7rem_8rem_minmax(0,1fr)] lg:items-end">
                    <div>
                        <label class="field-label" x-bind:for="'work-date-' + row.id">Fecha (opcional)</label>
                        <input type="date" x-bind:id="'work-date-' + row.id" x-model="row.date" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" x-bind:for="'work-start-' + row.id">Inicio</label>
                        <input type="time" x-bind:id="'work-start-' + row.id" x-model="row.start" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" x-bind:for="'work-end-' + row.id">Fin</label>
                        <input type="time" x-bind:id="'work-end-' + row.id" x-model="row.end" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" x-bind:for="'work-break-' + row.id">Descanso (min)</label>
                        <input type="number" min="0" max="1440" step="1" x-bind:id="'work-break-' + row.id" x-model="row.breakMinutes" class="field-input">
                    </div>
                    <div class="rounded-xl bg-stone-50 px-4 py-3 sm:col-span-2 lg:col-span-1">
                        <p class="text-xs font-medium text-stone-400">Resultado</p>
                        <p class="mt-0.5 text-sm font-semibold" x-bind:class="rowSummary(row).valid ? 'text-stone-900' : 'text-rose-600'" x-text="rowResultText(row)"></p>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <button type="button" class="btn-ghost" x-on:click="addRow()">
            <x-ui.icon name="clipboard" class="h-4 w-4"/> Agregar jornada
        </button>
        <button type="button" class="text-sm font-semibold text-stone-500 underline-offset-2 transition hover:text-stone-800 hover:underline" x-on:click="resetAll()">
            Restablecer
        </button>
    </div>

    <div class="relative mt-5 overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Total trabajado</p>
            <div class="mt-2 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                <p class="text-4xl font-semibold tracking-tight sm:text-5xl" x-text="totalWorkedLabel">7 h</p>
                <p class="text-sm font-medium text-amber-300" x-text="totalWorkedDecimal">7,00 h</p>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                    <p class="text-xs font-medium text-stone-400">Jornada bruta</p>
                    <p class="mt-1 text-base font-semibold text-white" x-text="totalGrossLabel">8 h</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                    <p class="text-xs font-medium text-stone-400">Descansos</p>
                    <p class="mt-1 text-base font-semibold text-white" x-text="totalBreakLabel">1 h</p>
                </div>
            </div>

            <p x-show="summary.hasErrors" x-cloak class="mt-4 rounded-xl bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200">
                Revisa las filas marcadas: hay jornadas con datos incompletos o inválidos.
            </p>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        Las jornadas se calculan en tu navegador y no se guardan.
    </p>
</div>
