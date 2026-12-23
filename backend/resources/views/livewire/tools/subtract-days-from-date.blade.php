<div x-data="subtractDaysFromDate()" class="mx-auto max-w-2xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Resta días a una fecha</h2>
        <p class="mt-1 text-sm text-stone-500">Calcula la fecha anterior que resulta al restar días a una fecha inicial.</p>
    </div>

    <div class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_12rem]">
            <div>
                <label for="subtract-date" class="field-label">Fecha inicial</label>
                <input id="subtract-date" type="date" x-model="date" class="field-input">
                <p class="mt-1 text-xs text-stone-500" x-text="inputLabel"></p>
            </div>
            <div>
                <label for="subtract-days" class="field-label">Días a restar</label>
                <input id="subtract-days" type="number" min="0" max="1000000" step="1" x-model="days" class="field-input font-mono text-lg">
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            <span class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Rápido</span>
            <template x-for="value in [1, 7, 30, 365]" :key="value">
                <button
                    type="button"
                    class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700"
                    x-on:click="setDays(value)"
                    x-text="'−' + value + (value === 1 ? ' día' : ' días')"
                ></button>
            </template>
            <button type="button" class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="useToday()">
                Hoy
            </button>
        </div>
    </div>

    <div class="relative mt-5 overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Fecha resultante</p>

            <template x-if="! result.ready">
                <p class="mt-3 text-sm leading-6 text-stone-300" x-text="result.error || 'Elige una fecha y escribe cuántos días quieres restar.'"></p>
            </template>

            <template x-if="result.ready">
                <div class="mt-3">
                    <p class="text-3xl font-semibold tracking-tight sm:text-4xl" x-text="result.longDate"></p>
                    <p class="mt-2 text-sm font-medium text-amber-300" x-text="result.iso"></p>
                    <p class="mt-3 text-sm leading-6 text-stone-300" x-text="result.description"></p>
                </div>
            </template>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        La fecha se calcula en tu navegador y no se guarda.
    </p>
</div>
