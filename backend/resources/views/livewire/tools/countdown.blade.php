<div x-data="countdown()" class="mx-auto max-w-2xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Contador regresivo</h2>
        <p class="mt-1 text-sm text-stone-500">Cuenta los días, horas, minutos y segundos que faltan para un evento.</p>
    </div>

    <div class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="countdown-name" class="field-label">Nombre del evento (opcional)</label>
                <input id="countdown-name" type="text" x-model="eventName" maxlength="80" placeholder="Ej. Año nuevo" class="field-input" autocomplete="off">
            </div>
            <div>
                <label for="countdown-target" class="field-label">Fecha y hora objetivo</label>
                <input id="countdown-target" type="datetime-local" x-model="target" x-on:input="onTargetChange()" class="field-input">
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            <span class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Rápido</span>
            <button type="button" class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="setPreset(1)">En 1 hora</button>
            <button type="button" class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="setPreset(24)">En 1 día</button>
            <button type="button" class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="setPreset(168)">En 7 días</button>
            <button type="button" class="rounded-full border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700 disabled:cursor-not-allowed disabled:opacity-40" x-on:click="clear()" x-bind:disabled="! target && ! eventName">Limpiar</button>
        </div>
    </div>

    <div class="relative mt-5 overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300" x-text="statusLabel">Elige una fecha y hora</p>
            <p class="mt-2 text-lg font-semibold tracking-tight" x-text="eventName || 'Cuenta regresiva'">Cuenta regresiva</p>

            <div class="mt-6 grid grid-cols-4 gap-2 sm:gap-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 px-2 py-4 text-center sm:px-4">
                    <p class="font-mono text-2xl font-semibold tabular-nums text-amber-300 sm:text-4xl" x-text="displayDays">--</p>
                    <p class="mt-1.5 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-stone-400 sm:text-xs">Días</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-2 py-4 text-center sm:px-4">
                    <p class="font-mono text-2xl font-semibold tabular-nums text-amber-300 sm:text-4xl" x-text="displayHours">--</p>
                    <p class="mt-1.5 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-stone-400 sm:text-xs">Horas</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-2 py-4 text-center sm:px-4">
                    <p class="font-mono text-2xl font-semibold tabular-nums text-amber-300 sm:text-4xl" x-text="displayMinutes">--</p>
                    <p class="mt-1.5 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-stone-400 sm:text-xs">Minutos</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-2 py-4 text-center sm:px-4">
                    <p class="font-mono text-2xl font-semibold tabular-nums text-amber-300 sm:text-4xl" x-text="displaySeconds">--</p>
                    <p class="mt-1.5 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-stone-400 sm:text-xs">Segundos</p>
                </div>
            </div>

            <p x-show="targetDateLabel" x-cloak class="mt-5 text-xs text-stone-400" x-text="targetDateLabel"></p>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El contador funciona en tu navegador y no guarda la fecha del evento.
    </p>
</div>
