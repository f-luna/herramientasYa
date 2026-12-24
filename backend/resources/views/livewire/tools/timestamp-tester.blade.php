<div x-data="timestampTester()" class="mx-auto max-w-5xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Probador de timestamps</h2>
        <p class="mt-1 text-sm text-stone-500">Convierte timestamps Unix a fechas y fechas a segundos o milisegundos, en UTC y hora local.</p>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="space-y-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-amber-600">Unix a fecha</p>
                <h3 class="mt-1 text-base font-semibold tracking-tight text-stone-950">Timestamp Unix</h3>
            </div>

            <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_10rem] sm:items-end">
                <div>
                    <label for="timestamp-unix" class="field-label">Timestamp</label>
                    <input id="timestamp-unix" type="text" inputmode="decimal" x-model="timestamp" spellcheck="false" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="timestamp-unit" class="field-label">Unidad</label>
                    <select id="timestamp-unit" x-model="unit" class="field-input">
                        <option value="seconds">Segundos</option>
                        <option value="milliseconds">Milisegundos</option>
                    </select>
                </div>
            </div>

            <button type="button" class="btn-ghost" x-on:click="setNowTimestamp()"><x-ui.icon name="clock" class="h-4 w-4"/> Usar ahora</button>

            <div class="rounded-2xl bg-stone-950 p-5 text-stone-100 shadow-lg">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Resultado</p>

                <template x-if="unixResult.error">
                    <p class="mt-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200" x-text="unixResult.error"></p>
                </template>

                <template x-if="! unixResult.ready && ! unixResult.error">
                    <p class="mt-3 text-sm text-stone-400">Escribe un timestamp para ver la fecha.</p>
                </template>

                <template x-if="unixResult.ready">
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs font-medium text-stone-400">ISO 8601 (UTC)</dt>
                            <dd class="mt-0.5 break-all font-mono text-xs text-white sm:text-sm" x-text="unixResult.isoUtc"></dd>
                        </div>
                        <div class="border-t border-white/10 pt-3">
                            <dt class="text-xs font-medium text-stone-400">UTC legible</dt>
                            <dd class="mt-0.5 font-mono text-xs text-white sm:text-sm" x-text="unixResult.utcReadable"></dd>
                        </div>
                        <div class="border-t border-white/10 pt-3">
                            <dt class="text-xs font-medium text-stone-400">Hora local</dt>
                            <dd class="mt-0.5 font-mono text-xs text-white sm:text-sm" x-text="unixResult.localReadable"></dd>
                        </div>
                        <div class="grid grid-cols-2 gap-3 border-t border-white/10 pt-3">
                            <div>
                                <dt class="text-xs font-medium text-stone-400">Segundos</dt>
                                <dd class="mt-0.5 font-mono text-sm text-amber-300" x-text="unixResult.seconds"></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-stone-400">Milisegundos</dt>
                                <dd class="mt-0.5 break-all font-mono text-sm text-amber-300" x-text="unixResult.milliseconds"></dd>
                            </div>
                        </div>
                    </dl>
                </template>
            </div>
        </div>

        <div class="space-y-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-amber-600">Fecha a Unix</p>
                <h3 class="mt-1 text-base font-semibold tracking-tight text-stone-950">Fecha y hora local</h3>
            </div>

            <div>
                <label for="timestamp-date" class="field-label">Fecha y hora</label>
                <input id="timestamp-date" type="datetime-local" x-model="dateTime" class="field-input">
            </div>

            <button type="button" class="btn-ghost" x-on:click="setNowDate()"><x-ui.icon name="clock" class="h-4 w-4"/> Usar ahora</button>

            <div class="rounded-2xl bg-stone-950 p-5 text-stone-100 shadow-lg">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Resultado</p>

                <template x-if="dateResult.error">
                    <p class="mt-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200" x-text="dateResult.error"></p>
                </template>

                <template x-if="dateResult.ready">
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <dt class="text-xs font-medium text-stone-400">Unix segundos</dt>
                                <dd class="mt-0.5 break-all font-mono text-lg font-semibold text-amber-300" x-text="dateResult.seconds"></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-stone-400">Unix milisegundos</dt>
                                <dd class="mt-0.5 break-all font-mono text-sm text-amber-300" x-text="dateResult.milliseconds"></dd>
                            </div>
                        </div>
                        <div class="border-t border-white/10 pt-3">
                            <dt class="text-xs font-medium text-stone-400">ISO 8601 (UTC)</dt>
                            <dd class="mt-0.5 break-all font-mono text-xs text-white sm:text-sm" x-text="dateResult.isoUtc"></dd>
                        </div>
                        <div class="border-t border-white/10 pt-3">
                            <dt class="text-xs font-medium text-stone-400">Hora local</dt>
                            <dd class="mt-0.5 font-mono text-xs text-white sm:text-sm" x-text="dateResult.localReadable"></dd>
                        </div>
                    </dl>
                </template>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        Las conversiones usan la zona horaria de tu navegador y no se guardan.
    </p>
</div>
