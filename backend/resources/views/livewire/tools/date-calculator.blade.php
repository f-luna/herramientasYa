<div x-data="dateCalculator()" class="mx-auto max-w-2xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de fechas</h2>
        <p class="mt-1 text-sm text-stone-500">Calcula cuántos días, semanas y días sueltos hay entre dos fechas.</p>
    </div>

    <div class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="date-range-start" class="field-label">Fecha inicial</label>
                <input id="date-range-start" type="date" x-model="start" class="field-input">
                <p class="mt-1 text-xs text-stone-500" x-text="startLabel"></p>
            </div>
            <div>
                <label for="date-range-end" class="field-label">Fecha final</label>
                <input id="date-range-end" type="date" x-model="end" class="field-input">
                <p class="mt-1 text-xs text-stone-500" x-text="endLabel"></p>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-stone-700">
                <input type="checkbox" x-model="includeEnd" class="h-4 w-4 rounded border-stone-300 text-amber-500 focus:ring-amber-400">
                Incluir el día final en la cuenta
            </label>
            <div class="flex flex-wrap gap-2">
                <button type="button" class="rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="swap()">
                    Intercambiar fechas
                </button>
                <button type="button" class="rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="useToday()">
                    Usar hoy
                </button>
            </div>
        </div>
    </div>

    <div class="relative mt-5 overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Días entre fechas</p>

            <template x-if="! result.ready">
                <p class="mt-3 text-sm leading-6 text-stone-300" x-text="result.error || 'Elige dos fechas para calcular la diferencia.'"></p>
            </template>

            <template x-if="result.ready">
                <div class="mt-3">
                    <p class="text-4xl font-semibold tracking-tight sm:text-5xl" x-text="result.count + ' ' + (result.count === 1 ? 'día' : 'días')"></p>
                    <p class="mt-3 text-sm leading-6 text-stone-300" x-text="result.description"></p>
                    <div class="mt-4 flex flex-wrap gap-2 text-xs font-medium text-stone-200">
                        <span class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5" x-text="result.weeks + (result.weeks === 1 ? ' semana' : ' semanas')"></span>
                        <span class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5" x-text="result.days + (result.days === 1 ? ' día' : ' días')"></span>
                    </div>
                    <p class="mt-4 text-xs text-stone-400">
                        <span x-text="startLabel"></span>
                        <span class="mx-1.5 text-amber-300">→</span>
                        <span x-text="endLabel"></span>
                    </p>
                </div>
            </template>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        Las fechas se calculan en tu navegador y no se guardan.
    </p>
</div>
