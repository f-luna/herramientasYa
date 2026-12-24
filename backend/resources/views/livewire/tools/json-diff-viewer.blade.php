<div x-data="jsonDiffViewer()" class="mx-auto max-w-5xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Visor de diferencias JSON</h2>
            <p class="mt-1 text-sm text-stone-500">Compara dos estructuras JSON y revisa exactamente qué rutas se añadieron, eliminaron o cambiaron.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="swap()"><x-ui.icon name="arrows-right-left" class="h-4 w-4"/> Intercambiar</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div>
            <label for="json-diff-a" class="field-label">JSON original</label>
            <textarea id="json-diff-a" rows="13" x-model="jsonA" spellcheck="false" placeholder='{"nombre":"HerramientasYa"}' class="field-input min-h-[18rem] resize-y font-mono text-sm leading-6"></textarea>
        </div>
        <div>
            <label for="json-diff-b" class="field-label">JSON nuevo</label>
            <textarea id="json-diff-b" rows="13" x-model="jsonB" spellcheck="false" placeholder='{"nombre":"HerramientasYa","version":2}' class="field-input min-h-[18rem] resize-y font-mono text-sm leading-6"></textarea>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl bg-stone-950 text-stone-100 shadow-lg">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 px-4 py-3 sm:px-5">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Diferencias</p>
            <div x-show="result.ready && ! result.identical" class="flex flex-wrap items-center gap-2 text-xs">
                <span class="rounded-full border border-emerald-400/30 bg-emerald-400/10 px-2.5 py-1 font-semibold text-emerald-300" x-text="'+' + result.counts.added + ' añadidas'"></span>
                <span class="rounded-full border border-rose-400/30 bg-rose-400/10 px-2.5 py-1 font-semibold text-rose-300" x-text="'−' + result.counts.removed + ' eliminadas'"></span>
                <span class="rounded-full border border-amber-400/30 bg-amber-400/10 px-2.5 py-1 font-semibold text-amber-300" x-text="result.counts.changed + ' cambiadas'"></span>
            </div>
        </div>

        <div class="p-4 sm:p-5">
            <template x-if="result.error">
                <div class="flex items-start gap-2.5 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-400/20 text-xs font-bold">!</span>
                    <p x-text="result.error"></p>
                </div>
            </template>

            <template x-if="! result.ready && ! result.error">
                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-white/15 px-6 py-10 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/5 text-amber-300"><x-ui.icon name="code-bracket" class="h-6 w-6"/></span>
                    <p class="mt-4 text-sm font-semibold text-white">Las diferencias aparecerán aquí</p>
                    <p class="mt-1.5 max-w-sm text-xs text-stone-400">Pega dos objetos o arrays JSON para compararlos por rutas.</p>
                </div>
            </template>

            <template x-if="result.ready && result.identical">
                <div class="flex items-center gap-2.5 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200">
                    <x-ui.icon name="check-circle" class="h-5 w-5"/>
                    Las dos estructuras JSON son idénticas.
                </div>
            </template>

            <template x-if="result.ready && ! result.identical">
                <div class="space-y-3">
                    <template x-for="(row, index) in result.rows" :key="index + '-' + row.path">
                        <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <code class="break-all font-mono text-xs font-semibold text-amber-300 sm:text-sm" x-text="row.path"></code>
                                <span
                                    class="rounded-full border px-2.5 py-0.5 text-[0.7rem] font-semibold uppercase tracking-wide"
                                    x-bind:class="row.type === 'added' ? 'border-emerald-400/30 bg-emerald-400/10 text-emerald-300' : (row.type === 'removed' ? 'border-rose-400/30 bg-rose-400/10 text-rose-300' : 'border-amber-400/30 bg-amber-400/10 text-amber-300')"
                                    x-text="row.type === 'added' ? 'Añadido' : (row.type === 'removed' ? 'Eliminado' : 'Cambiado')"
                                ></span>
                            </div>

                            <div class="mt-3 grid gap-2 sm:grid-cols-2">
                                <div x-show="row.type !== 'added'" class="rounded-lg border border-rose-400/20 bg-rose-400/10 p-3">
                                    <p class="text-[0.7rem] font-semibold uppercase tracking-wide text-rose-300">Antes</p>
                                    <pre class="mt-1.5 overflow-auto whitespace-pre-wrap break-words font-mono text-xs leading-5 text-rose-100" x-text="row.beforeLabel"></pre>
                                </div>
                                <div x-show="row.type !== 'removed'" class="rounded-lg border border-emerald-400/20 bg-emerald-400/10 p-3">
                                    <p class="text-[0.7rem] font-semibold uppercase tracking-wide text-emerald-300">Después</p>
                                    <pre class="mt-1.5 overflow-auto whitespace-pre-wrap break-words font-mono text-xs leading-5 text-emerald-100" x-text="row.afterLabel"></pre>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        La comparación se realiza en tu navegador y no se guardan los JSON.
    </p>
</div>
