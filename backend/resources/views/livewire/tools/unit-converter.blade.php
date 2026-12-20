<div>
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Convierte unidades en segundos</h2>
        <p class="mt-1 text-sm text-stone-500">Elige una categoría, las unidades y escribe el valor.</p>
    </div>

    <div class="mt-5 grid grid-cols-2 gap-2 rounded-2xl bg-stone-100 p-1.5 sm:grid-cols-4">
        @foreach ($categories as $key => $label)
            <button
                type="button"
                wire:click="setCategory('{{ $key }}')"
                class="rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $category === $key ? 'bg-white text-stone-950 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/60 hover:text-stone-900' }}"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] sm:items-end">
        <div>
            <label for="unit-from" class="field-label">De</label>
            <select id="unit-from" wire:model.live="from" class="field-input">
                @foreach ($units as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <button
            type="button"
            wire:click="swapUnits"
            class="mx-auto mb-0.5 inline-flex h-11 w-11 items-center justify-center rounded-xl border border-stone-200 bg-white text-stone-600 shadow-sm transition hover:border-amber-300 hover:text-amber-700 sm:mb-1"
            aria-label="Intercambiar unidades"
            title="Intercambiar unidades"
        >
            <x-ui.icon name="arrow-path" class="h-5 w-5"/>
        </button>

        <div>
            <label for="unit-to" class="field-label">A</label>
            <select id="unit-to" wire:model.live="to" class="field-input">
                @foreach ($units as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mt-5">
        <label for="unit-value" class="field-label">Valor</label>
        <input id="unit-value" type="text" inputmode="decimal" data-number-format wire:model.live.debounce.300ms="value" placeholder="Ej. 1.500" class="field-input" autocomplete="off">
        <p class="mt-1.5 text-xs text-stone-500">Puntos para miles y coma para decimales: 2.000.000,50.</p>
    </div>

    <div class="relative mt-6 overflow-hidden rounded-2xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
        <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-sky-400/20 blur-2xl"></div>
        <div class="relative">
            @if ($result['error'])
                <p class="flex items-center gap-2 text-sm font-medium text-rose-300">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-rose-400/15 text-rose-300">!</span>
                    {{ $result['error'] }}
                </p>
            @else
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-sky-300">Resultado</p>
                <p class="mt-2 break-all text-3xl font-semibold tracking-tight sm:text-4xl">{{ $result['value'] ?? '—' }}</p>
                <p class="mt-2 text-sm leading-6 text-stone-300">{{ $result['description'] }}</p>
            @endif
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        Conversión instantánea. No guardamos los valores introducidos.
    </p>
</div>
