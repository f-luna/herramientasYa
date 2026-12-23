<div x-data="stopwatch()" class="mx-auto max-w-2xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Cronómetro</h2>
        <p class="mt-1 text-sm text-stone-500">Mide tiempo con precisión de centésimas, pausa y registra vueltas.</p>
    </div>

    <div class="relative mt-5 overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300" x-text="running ? 'En marcha' : (elapsedMs > 0 ? 'Pausado' : 'Listo')">Listo</p>
            <p class="mt-4 font-mono text-4xl font-semibold tracking-tight tabular-nums sm:text-6xl" x-text="displayTime">00:00:00,00</p>
            <p class="mt-2 text-xs text-stone-400">Horas : minutos : segundos , centésimas</p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <button type="button" class="btn-accent min-w-36" x-on:click="toggle()" x-text="primaryLabel">Iniciar</button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-white/25 hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40"
                    x-on:click="lap()"
                    x-bind:disabled="! running && elapsedMs === 0"
                >
                    Vuelta
                </button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-white/25 hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40"
                    x-on:click="reset()"
                    x-bind:disabled="elapsedMs === 0 && laps.length === 0"
                >
                    Reiniciar
                </button>
            </div>
        </div>
    </div>

    <div x-show="laps.length > 0" x-cloak class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-400">Vueltas</h3>
            <span class="text-xs font-medium text-stone-500" x-text="laps.length + (laps.length === 1 ? ' vuelta' : ' vueltas')"></span>
        </div>
        <div class="mt-4 overflow-hidden rounded-xl border border-stone-100">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-400">
                    <tr>
                        <th class="px-4 py-2.5 font-semibold">#</th>
                        <th class="px-4 py-2.5 font-semibold">Parcial</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-mono tabular-nums text-stone-700">
                    <template x-for="lap in laps.slice().reverse()" :key="lap.number">
                        <tr>
                            <td class="px-4 py-2.5 font-sans font-semibold text-stone-900" x-text="lap.number"></td>
                            <td class="px-4 py-2.5" x-text="lap.splitLabel"></td>
                            <td class="px-4 py-2.5 text-right font-semibold text-stone-900" x-text="lap.totalLabel"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El cronómetro funciona en tu navegador y no guarda el tiempo medido.
    </p>
</div>
