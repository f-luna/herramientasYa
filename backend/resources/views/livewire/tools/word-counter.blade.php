@php
    $cards = [
        ['label' => 'Palabras', 'value' => $stats['words'], 'highlight' => true],
        ['label' => 'Caracteres', 'value' => $stats['characters'], 'highlight' => false],
        ['label' => 'Sin espacios', 'value' => $stats['characters_without_spaces'], 'highlight' => false],
        ['label' => 'Oraciones', 'value' => $stats['sentences'], 'highlight' => false],
        ['label' => 'Párrafos', 'value' => $stats['paragraphs'], 'highlight' => false],
    ];
@endphp

<div>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Cuenta palabras y caracteres</h2>
            <p class="mt-1 text-sm text-stone-500">Escribe o pega tu texto y consulta las métricas al instante.</p>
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

    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-5">
        @foreach ($cards as $card)
            <div class="rounded-2xl border p-4 {{ $card['highlight'] ? 'border-stone-900 bg-stone-950 text-white shadow-md' : 'border-stone-200/80 bg-stone-50 text-stone-950' }}">
                <p class="text-2xl font-semibold tracking-tight tabular-nums sm:text-[1.65rem]">{{ number_format($card['value'], 0, ',', '.') }}</p>
                <p class="mt-1 text-[0.7rem] font-semibold uppercase tracking-[0.12em] {{ $card['highlight'] ? 'text-amber-300' : 'text-stone-400' }}">{{ $card['label'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-5">
        <label for="word-counter-text" class="sr-only">Texto para analizar</label>
        <textarea
            id="word-counter-text"
            rows="8"
            wire:model.live.debounce.300ms="text"
            placeholder="Escribe o pega aquí tu texto..."
            class="field-input resize-y leading-7"
        ></textarea>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-500">
        <span class="inline-flex items-center gap-1.5">
            <x-ui.icon name="clock" class="h-4 w-4 text-amber-500"/>
            Tiempo estimado de lectura: <span class="font-semibold text-stone-700">{{ $stats['reading_time'] }} {{ $stats['reading_time'] === 1 ? 'minuto' : 'minutos' }}</span>
        </span>
        <span class="inline-flex items-center gap-1.5">
            <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/> Tu texto no se guarda.
        </span>
    </div>
</div>
