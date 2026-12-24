<div x-data="weightedAverageCalculator()" class="mx-auto max-w-4xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de promedio ponderado</h2>
            <p class="mt-1 text-sm text-stone-500">Calcula tu promedio con notas y porcentajes de cada actividad.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="space-y-3">
                <template x-for="(row, index) in rows" :key="row.id">
                    <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)_2.5rem] items-end gap-3">
                        <div>
                            <label class="field-label" x-bind:for="'weighted-grade-' + row.id" x-text="'Nota ' + (index + 1)"></label>
                            <input type="text" inputmode="decimal" data-number-format x-bind:id="'weighted-grade-' + row.id" x-model="row.grade" placeholder="Ej. 8" class="field-input font-mono" autocomplete="off">
                        </div>
                        <div>
                            <label class="field-label" x-bind:for="'weighted-weight-' + row.id">Peso (%)</label>
                            <input type="text" inputmode="decimal" data-number-format x-bind:id="'weighted-weight-' + row.id" x-model="row.weight" placeholder="Ej. 30" class="field-input font-mono" autocomplete="off">
                        </div>
                        <button type="button" class="inline-flex h-11 w-10 items-center justify-center rounded-xl border border-stone-200 text-stone-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600 disabled:cursor-not-allowed disabled:opacity-35" x-on:click="removeRow(index)" x-bind:disabled="rows.length <= 1" aria-label="Eliminar fila">
                            <x-ui.icon name="trash" class="h-4 w-4"></x-ui.icon>
                        </button>
                    </div>
                </template>
            </div>

            <button type="button" class="btn-ghost mt-4" x-on:click="addRow()">
                <x-ui.icon name="clipboard" class="h-4 w-4"/> Añadir nota
            </button>
            <p class="mt-3 text-xs leading-5 text-stone-500">Puedes usar pesos que sumen 100 o cualquier otro total: el promedio se normaliza automáticamente.</p>
        </div>

        <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
            <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Promedio ponderado</p>

                <template x-if="result.error">
                    <p class="mt-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200" x-text="result.error"></p>
                </template>

                <template x-if="! result.error">
                    <div>
                        <p class="mt-3 text-5xl font-semibold tracking-tight text-amber-300" x-text="num(result.average)"></p>
                        <div class="mt-5 flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                            <span class="text-stone-400">Peso total</span>
                            <span class="font-mono font-semibold text-white" x-text="num(result.totalWeight) + ' %'"></span>
                        </div>
                        <p class="mt-3 text-xs leading-5 text-stone-400">Cada nota se multiplica por su peso y se divide entre el peso total.</p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div x-show="! result.error && result.rows.length > 0" class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-400">Aporte de cada nota</h3>
        <div class="mt-4 overflow-x-auto rounded-xl border border-stone-100">
            <table class="w-full min-w-[28rem] text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-400">
                    <tr>
                        <th class="px-4 py-2.5 font-semibold">Nota</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Peso</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Peso normalizado</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Aporte</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-mono text-xs tabular-nums text-stone-700">
                    <template x-for="(row, index) in result.rows" :key="index">
                        <tr>
                            <td class="px-4 py-2.5 font-semibold text-stone-900" x-text="num(row.grade)"></td>
                            <td class="px-4 py-2.5 text-right" x-text="num(row.weight) + ' %'"></td>
                            <td class="px-4 py-2.5 text-right" x-text="num(row.normalizedWeight) + ' %'"></td>
                            <td class="px-4 py-2.5 text-right font-semibold text-amber-700" x-text="num(row.contribution)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        El promedio se calcula en tu navegador y no se guardan tus notas.
    </p>
</div>
