<div x-data="scientificNotationCalculator()" class="mx-auto max-w-5xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora de notación científica</h2>
            <p class="mt-1 text-sm text-stone-500">Convierte números decimales a notación científica y de notación científica a decimal.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_8rem] sm:items-end">
                <div>
                    <label for="scientific-decimal" class="field-label">Número decimal</label>
                    <input id="scientific-decimal" type="text" inputmode="decimal" x-model="decimal" placeholder="Ej. 12345" class="field-input font-mono text-lg" autocomplete="off">
                </div>
                <div>
                    <label for="scientific-decimals" class="field-label">Decimales</label>
                    <input id="scientific-decimals" type="number" min="0" max="10" step="1" x-model="decimals" class="field-input font-mono">
                </div>
            </div>

            <div class="mt-4 rounded-2xl bg-stone-950 p-5 text-white shadow-lg">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Notación científica</p>

                <template x-if="toScientific.error">
                    <p class="mt-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200" x-text="toScientific.error"></p>
                </template>

                <template x-if="! toScientific.error && ! toScientific.scientific">
                    <p class="mt-3 text-sm text-stone-400">Escribe un número decimal para convertirlo.</p>
                </template>

                <template x-if="! toScientific.error && toScientific.scientific">
                    <div>
                        <p class="mt-2 break-words font-mono text-3xl font-semibold tracking-tight text-amber-300" x-text="toScientific.scientific"></p>
                        <div class="mt-4 grid grid-cols-2 gap-3 border-t border-white/10 pt-3 text-sm">
                            <div>
                                <p class="text-xs text-stone-400">Coeficiente</p>
                                <p class="mt-0.5 font-mono text-white" x-text="String(toScientific.coefficient).replace('.', ',')"></p>
                            </div>
                            <div>
                                <p class="text-xs text-stone-400">Exponente</p>
                                <p class="mt-0.5 font-mono text-white" x-text="toScientific.exponent"></p>
                            </div>
                        </div>
                        <p class="mt-3 break-all font-mono text-xs text-stone-400" x-text="'Formato e: ' + toScientific.eNotation"></p>
                    </div>
                </template>
            </div>
        </div>

        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <label for="scientific-input" class="field-label">Notación científica</label>
                <input id="scientific-input" type="text" x-model="scientific" placeholder="Ej. 1,23 × 10^4 o 1.23e4" class="field-input font-mono text-lg" autocomplete="off">
                <p class="mt-1 text-xs text-stone-500">Acepta × 10^, x 10^, * 10^ o formato e.</p>
            </div>

            <div class="mt-4 rounded-2xl bg-stone-950 p-5 text-white shadow-lg">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Número decimal</p>

                <template x-if="fromScientific.error">
                    <p class="mt-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200" x-text="fromScientific.error"></p>
                </template>

                <template x-if="! fromScientific.error && ! fromScientific.decimal">
                    <p class="mt-3 text-sm text-stone-400">Escribe una notación científica para convertirla.</p>
                </template>

                <template x-if="! fromScientific.error && fromScientific.decimal">
                    <div>
                        <p class="mt-2 break-all font-mono text-3xl font-semibold tracking-tight text-amber-300" x-text="fromScientific.decimal"></p>
                        <p class="mt-3 text-xs text-stone-400" x-text="'Valor numérico: ' + fromScientific.value"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        Las conversiones se realizan en tu navegador y no se guardan los números.
    </p>
</div>
