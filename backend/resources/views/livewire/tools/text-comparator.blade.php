<div>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Compara dos textos</h2>
            <p class="mt-1 text-sm text-stone-500">Pega dos versiones y resalta las líneas, palabras, espacios o caracteres exactos que cambian.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" wire:click="swap" class="inline-flex items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-700 shadow-sm transition hover:border-amber-300 hover:text-amber-700">
                <x-ui.icon name="arrows-right-left" class="h-3.5 w-3.5"/> Intercambiar
            </button>
            <button type="button" wire:click="loadExample" class="inline-flex items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-700 shadow-sm transition hover:border-amber-300 hover:text-amber-700">
                <x-ui.icon name="sparkles" class="h-3.5 w-3.5"/> Ejemplo
            </button>
            <button type="button" wire:click="clear" class="inline-flex items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-700 shadow-sm transition hover:border-rose-200 hover:text-rose-600">
                <x-ui.icon name="trash" class="h-3.5 w-3.5"/> Limpiar
            </button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div>
            <label for="text-a" class="field-label">Texto original</label>
            <textarea id="text-a" rows="12" wire:model.live.debounce.300ms="textA" spellcheck="false" placeholder="Pega aquí la primera versión..." class="field-input min-h-[16rem] resize-y font-mono text-sm leading-6"></textarea>
        </div>
        <div>
            <label for="text-b" class="field-label">Texto nuevo</label>
            <textarea id="text-b" rows="12" wire:model.live.debounce.300ms="textB" spellcheck="false" placeholder="Pega aquí la segunda versión..." class="field-input min-h-[16rem] resize-y font-mono text-sm leading-6"></textarea>
        </div>
    </div>

    <p class="mt-3 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        La comparación se realiza al instante y no guardamos tus textos. Máximo 400 líneas por texto.
    </p>

    <div class="mt-6 overflow-hidden rounded-2xl bg-stone-950 text-stone-100 shadow-lg">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 px-4 py-3 sm:px-5">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Diferencias</p>
            @if ($hasContent && ! $error)
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="rounded-full border border-emerald-400/30 bg-emerald-400/10 px-2.5 py-1 font-semibold text-emerald-300">+{{ $added }} añadidas</span>
                    <span class="rounded-full border border-rose-400/30 bg-rose-400/10 px-2.5 py-1 font-semibold text-rose-300">−{{ $removed }} eliminadas</span>
                    <span class="rounded-full border border-white/15 bg-white/5 px-2.5 py-1 font-semibold text-stone-300">{{ $equal }} iguales</span>
                </div>
            @endif
        </div>

        <div class="p-4 sm:p-5">
            @if ($error)
                <div class="flex items-start gap-2.5 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-400/20 text-xs font-bold">!</span>
                    <p>{{ $error }}</p>
                </div>
            @elseif (! $hasContent)
                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-white/15 px-6 py-10 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/5 text-amber-300">
                        <x-ui.icon name="document-text" class="h-6 w-6"/>
                    </span>
                    <p class="mt-4 text-sm font-semibold text-white">Las diferencias aparecerán aquí</p>
                    <p class="mt-1.5 max-w-sm text-xs leading-5 text-stone-400">Escribe o pega dos textos para compararlos línea por línea.</p>
                </div>
            @elseif ($added === 0 && $removed === 0)
                <div class="flex items-center gap-2.5 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200">
                    <x-ui.icon name="check-circle" class="h-5 w-5"/>
                    Los dos textos son idénticos.
                </div>
            @else
                <div class="overflow-x-auto rounded-xl border border-white/10 bg-white/[0.03]">
                    @foreach ($rows as $row)
                        <div wire:key="diff-row-{{ $loop->index }}" class="flex gap-3 border-l-2 px-3 py-1 font-mono text-xs leading-5 {{ $row['type'] === 'added' ? 'border-emerald-400 bg-emerald-400/10 text-emerald-100' : ($row['type'] === 'removed' ? 'border-rose-400 bg-rose-400/10 text-rose-100' : 'border-transparent text-stone-300') }}">
                            <span class="w-4 shrink-0 select-none font-semibold {{ $row['type'] === 'added' ? 'text-emerald-300' : ($row['type'] === 'removed' ? 'text-rose-300' : 'text-stone-600') }}">{{ $row['prefix'] }}</span>
                            <span class="whitespace-pre-wrap break-words">
                                @if ($row['text'] === '')
                                    {{ ' ' }}
                                @else
                                    @foreach ($row['segments'] as $segment)
                                        @if ($segment['type'] === 'added')
                                            <span title="Añadido" class="box-decoration-clone rounded-[3px] bg-emerald-400/35 text-white underline decoration-emerald-300 decoration-2 underline-offset-2">{{ $segment['text'] }}</span>
                                        @elseif ($segment['type'] === 'removed')
                                            <span title="Eliminado" class="box-decoration-clone rounded-[3px] bg-rose-400/35 text-white line-through decoration-rose-300 decoration-2">{{ $segment['text'] }}</span>
                                        @else
                                            {{ $segment['text'] }}
                                        @endif
                                    @endforeach
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
