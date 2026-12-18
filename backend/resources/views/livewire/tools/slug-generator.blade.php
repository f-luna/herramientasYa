<div>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Convierte títulos en slugs limpios</h2>
            <p class="mt-1 text-sm text-stone-500">Minúsculas, sin acentos, con guiones y listo para tu URL.</p>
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

    <div class="mt-5">
        <label for="slug-text" class="field-label">Título o frase</label>
        <input
            id="slug-text"
            type="text"
            wire:model.live.debounce.250ms="text"
            placeholder="Ej. Cómo crear un slug perfecto para SEO"
            class="field-input"
            autocomplete="off"
            maxlength="220"
        >
    </div>

    <div x-data="{ copied: false }" class="mt-5 overflow-hidden rounded-2xl border border-stone-200/90 bg-stone-50">
        <div class="flex items-center justify-between gap-3 border-b border-stone-200/80 px-4 py-3 sm:px-5">
            <span class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-400">Slug generado</span>
            <button
                type="button"
                x-on:click="navigator.clipboard.writeText(@js($slug)).then(() => { copied = true; setTimeout(() => copied = false, 1800) })"
                x-bind:disabled="! @js($slug)"
                x-bind:class="copied ? 'border-emerald-300 bg-emerald-50 text-emerald-700' : 'border-stone-200 bg-white text-stone-700 hover:border-amber-300 hover:text-amber-700'"
                class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-semibold shadow-sm transition disabled:cursor-not-allowed disabled:opacity-40"
            >
                <x-ui.icon name="clipboard" class="h-3.5 w-3.5" x-show="! copied"/>
                <x-ui.icon name="check-circle" class="h-3.5 w-3.5" x-show="copied" x-cloak/>
                <span x-text="copied ? 'Copiado' : 'Copiar'">Copiar</span>
            </button>
        </div>
        <div class="px-4 py-5 sm:px-6">
            @if ($slug !== '')
                <p class="break-all font-mono text-lg font-semibold tracking-tight text-stone-950 sm:text-xl">{{ $slug }}</p>
                <p class="mt-2 text-xs text-stone-500">{{ mb_strlen($slug) }} caracteres · {{ $segments }} {{ $segments === 1 ? 'palabra' : 'palabras' }}</p>
                <div class="mt-4 flex max-w-full items-center gap-2 rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs text-stone-500">
                    <x-ui.icon name="search" class="h-3.5 w-3.5 shrink-0 text-stone-400"/>
                    <span class="truncate">tusitio.com/herramientas/<span class="font-semibold text-stone-700">{{ $slug }}</span></span>
                </div>
            @else
                <p class="font-mono text-lg text-stone-400">tu-slug-aqui</p>
                <p class="mt-2 text-xs text-stone-500">Escribe un título para generar el slug automáticamente.</p>
            @endif
        </div>
    </div>

    <div class="mt-5 flex flex-wrap gap-2">
        @foreach (['Minúsculas', 'Sin acentos', 'Con guiones', 'Sin símbolos raros', 'Listo para SEO'] as $feature)
            <span class="inline-flex items-center gap-1.5 rounded-full border border-stone-200 bg-white px-3 py-1 text-xs font-medium text-stone-600">
                <x-ui.icon name="check" class="h-3.5 w-3.5 text-emerald-500"/> {{ $feature }}
            </span>
        @endforeach
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El texto se procesa al instante y no se guarda.
    </p>
</div>
