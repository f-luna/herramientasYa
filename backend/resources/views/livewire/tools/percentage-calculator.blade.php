@php
    $modes = [
        'percent_of' => '¿Cuánto es X%?',
        'what_percent' => '¿Qué porcentaje es?',
        'change' => 'Aumentar o disminuir',
    ];
@endphp

<div>
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calcula porcentajes al instante</h2>
        <p class="mt-1 text-sm text-stone-500">Elige el tipo de cálculo e introduce los valores. Puntos para miles y coma para decimales: 2.000.000,50.</p>
    </div>

    <div class="mt-5 grid gap-2 rounded-2xl bg-stone-100 p-1.5 sm:grid-cols-3">
        @foreach ($modes as $key => $label)
            <button
                type="button"
                wire:click="setMode('{{ $key }}')"
                class="rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $mode === $key ? 'bg-white text-stone-950 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/60 hover:text-stone-900' }}"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div wire:key="percentage-fields-{{ $mode }}" class="mt-6 grid gap-5 {{ $mode === 'change' ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }}">
        @if ($mode === 'percent_of')
            <div>
                <label for="pc-percentage" class="field-label">Porcentaje</label>
                <div class="relative">
                    <input id="pc-percentage" type="text" inputmode="decimal" data-number-format wire:model.live.debounce.300ms="percentage" placeholder="Ej. 25" class="field-input pr-10" autocomplete="off">
                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-sm font-semibold text-stone-400">%</span>
                </div>
            </div>
            <div>
                <label for="pc-value" class="field-label">Valor total</label>
                <input id="pc-value" type="text" inputmode="decimal" data-number-format wire:model.live.debounce.300ms="value" placeholder="Ej. 2.000" class="field-input" autocomplete="off">
            </div>
        @elseif ($mode === 'what_percent')
            <div>
                <label for="pc-part" class="field-label">Parte</label>
                <input id="pc-part" type="text" inputmode="decimal" data-number-format wire:model.live.debounce.300ms="part" placeholder="Ej. 50" class="field-input" autocomplete="off">
            </div>
            <div>
                <label for="pc-total" class="field-label">Total</label>
                <input id="pc-total" type="text" inputmode="decimal" data-number-format wire:model.live.debounce.300ms="total" placeholder="Ej. 200" class="field-input" autocomplete="off">
            </div>
        @else
            <div>
                <label for="pc-direction" class="field-label">Operación</label>
                <select id="pc-direction" wire:model.live="direction" class="field-input">
                    <option value="increase">Aumentar</option>
                    <option value="decrease">Disminuir</option>
                </select>
            </div>
            <div>
                <label for="pc-change-percentage" class="field-label">Porcentaje</label>
                <div class="relative">
                    <input id="pc-change-percentage" type="text" inputmode="decimal" data-number-format wire:model.live.debounce.300ms="percentage" placeholder="Ej. 15" class="field-input pr-10" autocomplete="off">
                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-sm font-semibold text-stone-400">%</span>
                </div>
            </div>
            <div>
                <label for="pc-change-value" class="field-label">Valor inicial</label>
                <input id="pc-change-value" type="text" inputmode="decimal" data-number-format wire:model.live.debounce.300ms="value" placeholder="Ej. 1.200" class="field-input" autocomplete="off">
            </div>
        @endif
    </div>

    <div class="relative mt-6 overflow-hidden rounded-2xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
        <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative">
            @if ($result['error'])
                <p class="flex items-center gap-2 text-sm font-medium text-rose-300">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-rose-400/15 text-rose-300">!</span>
                    {{ $result['error'] }}
                </p>
            @else
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">{{ $result['label'] }}</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $result['value'] ?? '—' }}</p>
                <p class="mt-2 text-sm leading-6 text-stone-300">{{ $result['description'] }}</p>
                @if ($result['formula'])
                    <div class="mt-4 inline-flex rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 font-mono text-xs text-stone-300">
                        {{ $result['formula'] }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El cálculo se realiza al instante y no guardamos los valores.
    </p>
</div>
