<div>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Valida tu HTML</h2>
            <p class="mt-1 text-sm text-stone-500">Detecta etiquetas sin cerrar, cierres incorrectos, ids duplicados, imágenes sin alt y más.</p>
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
                <label for="html-input" class="field-label mb-0">Código HTML</label>
                <span class="text-xs text-stone-400">Máximo 100.000 caracteres</span>
            </div>
            <textarea
                id="html-input"
                rows="16"
                wire:model="html"
                spellcheck="false"
                autocomplete="off"
                autocapitalize="off"
                placeholder="<div><h1>Hola mundo</h1></div>"
                class="field-input min-h-[22rem] flex-1 resize-y font-mono text-sm leading-6"
            ></textarea>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <button type="button" wire:click="validateHtml" class="btn-accent" wire:loading.attr="disabled" wire:target="validateHtml,loadExample">
                    <x-ui.icon name="check-circle" class="h-4 w-4"/> Validar HTML
                </button>
                <span class="text-xs text-stone-500">Se revisan etiquetas, atributos y estructura.</span>
            </div>

            <p class="mt-3 flex items-center gap-2 text-xs text-stone-500">
                <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
                El análisis se realiza al instante y no guardamos tu código.
            </p>
        </div>

        <div class="flex flex-col overflow-hidden rounded-2xl bg-stone-950 text-stone-100 shadow-lg">
            <div class="flex items-center justify-between gap-3 border-b border-white/10 px-4 py-3 sm:px-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Resultado</p>
                    <p class="mt-0.5 text-[0.7rem] text-stone-400">
                        @if ($error)
                            Revisa el código
                        @elseif ($issues !== null)
                            {{ $tagCount }} {{ $tagCount === 1 ? 'etiqueta analizada' : 'etiquetas analizadas' }}
                        @else
                            Esperando HTML
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex flex-1 flex-col p-4 sm:p-5">
                @if ($error)
                    <div class="flex items-start gap-2.5 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-400/20 text-xs font-bold">!</span>
                        <p>{{ $error }}</p>
                    </div>
                @elseif ($issues === null)
                    <div class="flex flex-1 flex-col items-center justify-center rounded-xl border border-dashed border-white/15 px-6 py-12 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/5 text-amber-300">
                            <x-ui.icon name="code-bracket" class="h-6 w-6"/>
                        </span>
                        <p class="mt-4 text-sm font-semibold text-white">El resultado aparecerá aquí</p>
                        <p class="mt-1.5 max-w-xs text-xs leading-5 text-stone-400">Pega tu HTML y pulsa Validar HTML para detectar errores.</p>
                    </div>
                @elseif (count($issues) === 0)
                    <div class="flex items-start gap-2.5 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200">
                        <x-ui.icon name="check-circle" class="h-5 w-5 shrink-0"/>
                        <div>
                            <p class="font-semibold">HTML válido</p>
                            <p class="mt-1 text-xs text-emerald-200/90">No se encontraron errores de estructura ni atributos obligatorios.</p>
                        </div>
                    </div>
                @else
                    <div class="space-y-3">
                        <div class="flex items-start gap-2.5 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-400/20 text-xs font-bold">!</span>
                            <p>{{ count($issues) }} {{ count($issues) === 1 ? 'error encontrado' : 'errores encontrados' }}</p>
                        </div>
                        <ul class="space-y-2">
                            @foreach ($issues as $issue)
                                <li wire:key="html-issue-{{ $loop->index }}" class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-sm">
                                    <span class="shrink-0 rounded-md bg-rose-400/15 px-2 py-0.5 font-mono text-xs font-semibold text-rose-300">Línea {{ $issue['line'] }}</span>
                                    <span class="text-stone-200">{{ $issue['message'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
