<div x-data="pomodoroTimer()" class="mx-auto max-w-2xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Temporizador Pomodoro</h2>
        <p class="mt-1 text-sm text-stone-500">Organiza sesiones de trabajo con descansos cortos y largos.</p>
    </div>

    <div class="relative mt-5 overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-amber-300">
                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                    <span x-text="phaseLabel">Trabajo</span>
                </div>
                <p class="text-xs font-medium text-stone-400" x-text="phaseHint">Concentración sin interrupciones</p>
            </div>

            <p class="mt-6 text-center font-mono text-5xl font-semibold tracking-tight tabular-nums sm:text-6xl" x-text="displayRemaining">25:00</p>
            <p class="mt-2 text-center text-xs text-stone-400" x-text="status === 'running' ? 'En marcha' : (status === 'paused' ? 'Pausado' : 'Listo para empezar')">Listo para empezar</p>

            <div class="mt-5 h-2 overflow-hidden rounded-full bg-white/10">
                <div
                    class="h-full rounded-full transition-[width] duration-300"
                    x-bind:class="phase === 'work' ? 'bg-amber-400' : (phase === 'short' ? 'bg-emerald-400' : 'bg-sky-400')"
                    x-bind:style="'width: ' + progress + '%'"
                ></div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-300">
                <span x-text="sessionsCompleted + (sessionsCompleted === 1 ? ' sesión completada' : ' sesiones completadas')">0 sesiones completadas</span>
                <span x-text="'Próximo descanso largo en ' + sessionsUntilLong + (sessionsUntilLong === 1 ? ' sesión' : ' sesiones')"></span>
            </div>

            <p x-show="notice" x-cloak x-text="notice" class="mt-4 rounded-xl bg-white/10 px-4 py-3 text-sm font-medium text-emerald-200"></p>
            <p x-show="error" x-cloak x-text="error" class="mt-3 rounded-xl bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-300"></p>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <button type="button" class="btn-accent min-w-36" x-on:click="toggle()" x-text="primaryLabel">Iniciar</button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-white/25 hover:bg-white/10"
                    x-on:click="skip()"
                >
                    Saltar fase
                </button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-white/25 hover:bg-white/10"
                    x-on:click="reset()"
                >
                    Reiniciar
                </button>
            </div>
        </div>
    </div>

    <div class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-400">Configuración</h3>
        <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div>
                <label for="pomodoro-work" class="field-label">Trabajo (min)</label>
                <input id="pomodoro-work" type="number" min="1" max="180" step="1" x-model.number="workMinutes" x-on:input="syncDuration()" x-bind:disabled="status !== 'ready'" class="field-input">
            </div>
            <div>
                <label for="pomodoro-short" class="field-label">Descanso corto</label>
                <input id="pomodoro-short" type="number" min="1" max="60" step="1" x-model.number="shortMinutes" x-on:input="syncDuration()" x-bind:disabled="status !== 'ready'" class="field-input">
            </div>
            <div>
                <label for="pomodoro-long" class="field-label">Descanso largo</label>
                <input id="pomodoro-long" type="number" min="1" max="180" step="1" x-model.number="longMinutes" x-on:input="syncDuration()" x-bind:disabled="status !== 'ready'" class="field-input">
            </div>
            <div>
                <label for="pomodoro-every" class="field-label">Sesiones por ciclo</label>
                <input id="pomodoro-every" type="number" min="1" max="12" step="1" x-model.number="longEvery" x-on:input="syncDuration()" x-bind:disabled="status !== 'ready'" class="field-input">
            </div>
        </div>
        <p class="mt-3 text-xs text-stone-500">Por defecto: 25 minutos de trabajo, 5 de descanso corto, 15 de descanso largo y un descanso largo cada 4 sesiones.</p>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        Los ciclos se controlan en tu navegador y no se guardan.
    </p>
</div>
