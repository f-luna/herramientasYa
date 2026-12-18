<div>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Formatea, valida y minifica JSON</h2>
            <p class="mt-1 text-sm text-stone-500">Pega tu JSON, elige la sangría y obtén una versión legible o compacta.</p>
        </div>
        <div class="flex shrink-0 gap-2">
            <button type="button" wire:click="loadExample" class="inline-flex items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-700 shadow-sm transition hover:border-amber-300 hover:text-amber-700">
                <x-ui.icon name="sparkles" class="h-3.5 w-3.5"/> Ejemplo
            </button>
            <button type="button" wire:click="clear" class="inline-flex items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-700 shadow-sm transition hover:border-rose-200 hover:text-rose-600">
                <x-ui.icon name="trash" class="h-3.5 w-3.5"/> Limpiar
            </button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="flex flex-col">
            <div class="mb-2 flex items-center justify-between gap-3">
                <label for="json-input" class="field-label mb-0">JSON de entrada</label>
                <span class="text-xs text-stone-400">Máximo 100.000 caracteres</span>
            </div>
            <textarea
                id="json-input"
                rows="16"
                wire:model="input"
                spellcheck="false"
                autocomplete="off"
                autocapitalize="off"
                placeholder='{"ejemplo": true, "herramienta": "HerramientasYa"}'
                class="field-input min-h-[22rem] flex-1 resize-y font-mono text-sm leading-6"
            ></textarea>

            <div class="mt-4 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <label for="json-indent" class="field-label">Sangría</label>
                    <select id="json-indent" wire:model.live="indent" class="field-input w-auto min-w-40">
                        <option value="2">2 espacios</option>
                        <option value="4">4 espacios</option>
                        <option value="tab">Tabulador</option>
                    </select>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" wire:click="format" class="btn-accent" wire:loading.attr="disabled" wire:target="format,minify,loadExample">
                        <x-ui.icon name="sparkles" class="h-4 w-4"/> Formatear
                    </button>
                    <button type="button" wire:click="minify" class="btn-ghost" wire:loading.attr="disabled" wire:target="format,minify,loadExample">
                        <x-ui.icon name="bolt" class="h-4 w-4"/> Minificar
                    </button>
                </div>
            </div>

            <p class="mt-3 flex items-center gap-2 text-xs text-stone-500">
                <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
                El procesamiento ocurre al instante y no guardamos tu JSON.
            </p>
        </div>

        <div class="flex flex-col overflow-hidden rounded-2xl bg-stone-950 text-stone-100 shadow-lg">
            <div class="flex items-center justify-between gap-3 border-b border-white/10 px-4 py-3 sm:px-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Resultado</p>
                    <p class="mt-0.5 text-[0.7rem] text-stone-400">
                        {{ $output !== '' ? $lines.' '.($lines === 1 ? 'línea' : 'líneas').' · '.number_format($characters, 0, ',', '.').' caracteres' : 'Esperando JSON' }}
                    </p>
                </div>
                <div x-data="{ copied: false }">
                    <button
                        type="button"
                        x-on:click="navigator.clipboard.writeText(@js($output)).then(() => { copied = true; setTimeout(() => copied = false, 1800) })"
                        x-bind:disabled="! @js($output)"
                        x-bind:class="copied ? 'border-emerald-400/40 bg-emerald-400/15 text-emerald-300' : 'border-white/15 bg-white/5 text-white hover:bg-white/10'"
                        class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-semibold transition disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        <x-ui.icon name="clipboard" class="h-3.5 w-3.5" x-show="! copied"/>
                        <x-ui.icon name="check-circle" class="h-3.5 w-3.5" x-show="copied" x-cloak/>
                        <span x-text="copied ? 'Copiado' : 'Copiar'">Copiar</span>
                    </button>
                </div>
            </div>

            <div class="flex flex-1 flex-col p-4 sm:p-5">
                @if ($error)
                    <div class="flex items-start gap-2.5 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-400/20 text-xs font-bold">!</span>
                        <p>{{ $error }}</p>
                    </div>
                    <div class="mt-4 flex flex-1 items-center justify-center rounded-xl border border-dashed border-white/15 px-6 py-12 text-center">
                        <p class="max-w-xs text-xs leading-5 text-stone-400">Corrige el JSON y vuelve a pulsar Formatear o Minificar.</p>
                    </div>
                @elseif ($output !== '')
                    <textarea
                        readonly
                        aria-label="Resultado JSON"
                        class="min-h-[22rem] w-full flex-1 resize-none rounded-xl border border-white/10 bg-white/5 p-4 font-mono text-sm leading-6 text-stone-100 outline-none"
                    >{{ $output }}</textarea>
                @else
                    <div class="flex flex-1 flex-col items-center justify-center rounded-xl border border-dashed border-white/15 px-6 py-12 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/5 text-amber-300">
                            <x-ui.icon name="code-bracket" class="h-6 w-6"/>
                        </span>
                        <p class="mt-4 text-sm font-semibold text-white">Tu JSON formateado aparecerá aquí</p>
                        <p class="mt-1.5 max-w-xs text-xs leading-5 text-stone-400">Pega un JSON, elige la sangría y pulsa Formatear o Minificar.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-5 flex flex-wrap gap-2">
        @foreach (['Valida la sintaxis', 'Conserva acentos y emojis', 'Compatible con objetos y arreglos', 'Sin registro'] as $feature)
            <span class="inline-flex items-center gap-1.5 rounded-full border border-stone-200 bg-white px-3 py-1 text-xs font-medium text-stone-600">
                <x-ui.icon name="check" class="h-3.5 w-3.5 text-emerald-500"/> {{ $feature }}
            </span>
        @endforeach
    </div>
</div>
