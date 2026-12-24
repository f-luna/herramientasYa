<div x-data="regexTester()" class="mx-auto max-w-5xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Probador de expresiones Regex</h2>
            <p class="mt-1 text-sm text-stone-500">Prueba patrones, flags, coincidencias y grupos de captura en tu navegador.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="space-y-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <label for="regex-pattern" class="field-label">Expresión regular</label>
                <div class="flex items-center gap-2">
                    <span class="font-mono text-sm text-stone-400">/</span>
                    <input id="regex-pattern" type="text" x-model="pattern" spellcheck="false" placeholder="(\w+)@(\w+\.\w+)" class="field-input min-w-0 font-mono text-sm" autocomplete="off">
                    <span class="font-mono text-sm text-stone-400">/</span>
                    <input type="text" x-model="flags" maxlength="8" aria-label="Flags" class="field-input w-20 text-center font-mono text-sm" autocomplete="off">
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <template x-for="flag in ['g', 'i', 'm', 's', 'u', 'y']" :key="flag">
                    <button
                        type="button"
                        class="rounded-full border px-3 py-1.5 font-mono text-xs font-semibold transition"
                        x-bind:class="flags.includes(flag) ? 'border-amber-300 bg-amber-50 text-amber-800' : 'border-stone-200 bg-white text-stone-600 hover:border-amber-200'"
                        x-on:click="toggleFlag(flag)"
                        x-text="flag"
                    ></button>
                </template>
            </div>

            <div>
                <label for="regex-text" class="field-label">Texto de prueba</label>
                <textarea id="regex-text" rows="12" x-model="text" spellcheck="false" placeholder="Pega aquí el texto donde buscar..." class="field-input min-h-[16rem] resize-y font-mono text-sm leading-6"></textarea>
            </div>

            <p class="text-xs text-stone-500">Flags: g global, i ignorar mayúsculas, m multilínea, s punto coincide con salto de línea, u Unicode, y sticky. Máximo 50.000 caracteres.</p>
        </div>

        <div class="rounded-2xl bg-stone-950 p-5 text-stone-100 shadow-lg sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Resultado</p>
                <span x-show="result.ready && ! result.error" class="rounded-full border border-emerald-400/30 bg-emerald-400/10 px-2.5 py-1 text-xs font-semibold text-emerald-300" x-text="result.count + (result.count === 1 ? ' coincidencia' : ' coincidencias')"></span>
            </div>

            <template x-if="result.error">
                <p class="mt-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200" x-text="result.error"></p>
            </template>

            <template x-if="! result.ready && ! result.error">
                <div class="mt-6 flex flex-col items-center justify-center rounded-xl border border-dashed border-white/15 px-6 py-10 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/5 text-amber-300"><x-ui.icon name="code-bracket" class="h-6 w-6"/></span>
                    <p class="mt-4 text-sm font-semibold text-white">Escribe una expresión regular</p>
                    <p class="mt-1.5 text-xs text-stone-400">Las coincidencias y grupos aparecerán aquí.</p>
                </div>
            </template>

            <template x-if="result.ready && ! result.error">
                <div class="mt-4 space-y-4">
                    <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Texto resaltado</p>
                        <p class="max-h-64 overflow-auto whitespace-pre-wrap break-words font-mono text-xs leading-6">
                            <template x-for="(segment, index) in result.highlighted" :key="index">
                                <span x-bind:class="segment.match ? 'rounded-sm bg-amber-400/35 px-0.5 text-amber-100' : 'text-stone-300'" x-text="segment.text"></span>
                            </template>
                        </p>
                    </div>

                    <p x-show="result.truncated" class="rounded-lg bg-amber-400/10 px-3 py-2 text-xs text-amber-200">Se muestran las primeras 1000 coincidencias.</p>

                    <template x-if="result.count === 0">
                        <p class="rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-stone-300">No se encontraron coincidencias.</p>
                    </template>

                    <div x-show="result.count > 0" class="max-h-72 space-y-2 overflow-auto pr-1">
                        <template x-for="(match, index) in result.matches" :key="index">
                            <div class="rounded-xl border border-white/10 bg-white/[0.03] p-3">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-semibold text-amber-300" x-text="'#' + (index + 1) + ' · posición ' + match.index + '–' + match.end"></span>
                                    <span class="font-mono text-stone-500" x-text="'[' + match.index + ', ' + match.end + ')'"></span>
                                </div>
                                <p class="mt-1.5 break-words font-mono text-sm text-white" x-text="match.value === '' ? '(coincidencia vacía)' : match.value"></p>
                                <template x-if="match.groups.length > 0">
                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        <template x-for="(group, groupIndex) in match.groups" :key="groupIndex">
                                            <span class="rounded-md border border-white/10 bg-white/5 px-2 py-0.5 font-mono text-[0.7rem] text-stone-300" x-text="'$' + (groupIndex + 1) + ': ' + (group === '' ? '(vacío)' : group)"></span>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        La prueba se ejecuta en tu navegador y no se guarda el patrón ni el texto.
    </p>
</div>
