<div x-data="timer()" class="mx-auto max-w-2xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Temporizador</h2>
        <p class="mt-1 text-sm text-stone-500">Crea cuentas regresivas y recibe un aviso cuando llegue a cero.</p>
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-2">
        <span class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Preajustes</span>
        <template x-for="preset in [1, 5, 10, 15, 25, 45, 60]" :key="preset">
            <button
                type="button"
                class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700"
                x-on:click="setPreset(preset)"
                x-text="preset + ' min'"
            ></button>
        </template>
    </div>

    <div class="relative mt-4 overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300" x-text="statusLabel">Listo</p>
            <p class="mt-4 font-mono text-5xl font-semibold tracking-tight tabular-nums sm:text-6xl" x-text="displayRemaining">05:00</p>
            <p x-show="error" x-cloak x-text="error" class="mt-3 text-sm font-medium text-rose-300"></p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <button type="button" class="btn-accent min-w-36" x-on:click="toggle()" x-text="primaryLabel">Iniciar</button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-white/25 hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40"
                    x-on:click="reset()"
                    x-bind:disabled="status === 'idle'"
                >
                    Reiniciar
                </button>
            </div>
        </div>
    </div>

    <div class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-400">Definir tiempo</h3>
        <div class="mt-4 grid grid-cols-3 gap-3">
            <div>
                <label for="timer-hours" class="field-label">Horas</label>
                <input id="timer-hours" type="number" min="0" max="99" step="1" x-model="hours" x-on:input="handleInput()" x-bind:disabled="status === 'running' || status === 'paused'" class="field-input text-center font-mono text-lg">
            </div>
            <div>
                <label for="timer-minutes" class="field-label">Minutos</label>
                <input id="timer-minutes" type="number" min="0" max="59" step="1" x-model="minutes" x-on:input="handleInput()" x-bind:disabled="status === 'running' || status === 'paused'" class="field-input text-center font-mono text-lg">
            </div>
            <div>
                <label for="timer-seconds" class="field-label">Segundos</label>
                <input id="timer-seconds" type="number" min="0" max="59" step="1" x-model="seconds" x-on:input="handleInput()" x-bind:disabled="status === 'running' || status === 'paused'" class="field-input text-center font-mono text-lg">
            </div>
        </div>
        <p class="mt-3 text-xs text-stone-500">Puedes cambiar el tiempo mientras el temporizador está listo o detenido. El aviso suena al terminar.</p>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        La cuenta regresiva se ejecuta en tu navegador y no se guarda.
    </p>
</div>
