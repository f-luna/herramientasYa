<div x-data="gradeCalculator()" class="mx-auto max-w-4xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de notas</h2>
            <p class="mt-1 text-sm text-stone-500">Descubre qué nota necesitas en lo que queda del curso para aprobar.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 md:grid-cols-2">
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="grade-current" class="field-label">Nota actual</label>
                    <input id="grade-current" type="text" inputmode="decimal" data-number-format x-model="currentGrade" class="field-input font-mono text-lg" autocomplete="off">
                </div>
                <div>
                    <label for="grade-weight" class="field-label">Porcentaje ya evaluado (%)</label>
                    <input id="grade-weight" type="text" inputmode="decimal" data-number-format x-model="evaluatedWeight" class="field-input font-mono text-lg" autocomplete="off">
                </div>
                <div>
                    <label for="grade-passing" class="field-label">Nota para aprobar</label>
                    <input id="grade-passing" type="text" inputmode="decimal" data-number-format x-model="passingGrade" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="grade-max" class="field-label">Nota máxima</label>
                    <input id="grade-max" type="text" inputmode="decimal" data-number-format x-model="maxGrade" class="field-input font-mono" autocomplete="off">
                </div>
            </div>
            <p class="mt-4 text-xs leading-5 text-stone-500">Sirve para escalas de 0 a 10, de 0 a 20, de 0 a 100 o cualquier otra. La nota actual y la nota para aprobar deben usar la misma escala.</p>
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
                        <p class="mt-3 text-xs font-medium text-stone-400">Nota necesaria en lo que queda</p>
                        <p class="mt-1 text-5xl font-semibold tracking-tight text-amber-300" x-text="num(result.required)"></p>

                        <p x-show="result.alreadyPassing" class="mt-4 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200">Ya tienes la nota mínima asegurada. Incluso con la nota más baja en lo restante apruebas.</p>
                        <p x-show="! result.alreadyPassing && ! result.possible" class="mt-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200" x-text="'No es posible con esos datos: necesitarías ' + num(result.requiredRaw) + ' y la nota máxima es ' + num(result.maxGrade) + '.'"></p>
                        <p x-show="! result.alreadyPassing && result.possible" class="mt-4 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm leading-6 text-stone-200" x-text="'Necesitas al menos ' + num(result.required) + ' en el ' + num(result.remainingWeight) + ' % que queda para alcanzar el ' + num(result.passingGrade) + '.'"></p>

                        <div class="mt-4 flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">
                            <span class="text-stone-400">Peso restante por evaluar</span>
                            <span class="font-mono font-semibold text-white" x-text="num(result.remainingWeight) + ' %'"></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        El cálculo se realiza en tu navegador y no se guardan tus notas.
    </p>
</div>
