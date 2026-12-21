@php
    $modes = [
        'direct' => 'Directa',
        'inverse' => 'Inversa',
    ];
    $labels = $mode === 'inverse'
        ? ['a' => 'Valor A', 'b' => 'Valor B', 'c' => 'Valor C']
        : ['a' => 'A', 'b' => 'B', 'c' => 'C'];
@endphp

<div>
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Resuelve una regla de tres</h2>
        <p class="mt-1 text-sm text-stone-500">Calcula el valor que falta en una proporción directa o inversa.</p>
    </div>

    <div class="mt-5 grid gap-2 rounded-2xl bg-stone-100 p-1.5 sm:grid-cols-2">
        @foreach ($modes as $key => $label)
            <button
                type="button"
                wire:click="setMode('{{ $key }}')"
                class="rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $mode === $key ? 'bg-white text-stone-950 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/60 hover:text-stone-900' }}"
            >
                Regla de tres {{ strtolower($label) }}
            </button>
        @endforeach
    </div>

    <div wire:key="rule-three-{{ $mode }}" class="mt-6 grid gap-5 sm:grid-cols-3">
        <div>
            <label for="r3-a" class="field-label">{{ $labels['a'] }}</label>
            <input id="r3-a" type="text" inputmode="decimal" data-number-format wire:model.live.debounce.300ms="a" placeholder="Ej. 2" class="field-input" autocomplete="off">
        </div>
        <div>
            <label for="r3-b" class="field-label">{{ $labels['b'] }}</label>
            <input id="r3-b" type="text" inputmode="decimal" data-number-format wire:model.live.debounce.300ms="b" placeholder="Ej. 6" class="field-input" autocomplete="off">
        </div>
        <div>
            <label for="r3-c" class="field-label">{{ $labels['c'] }}</label>
            <input id="r3-c" type="text" inputmode="decimal" data-number-format wire:model.live.debounce.300ms="c" placeholder="{{ $mode === 'inverse' ? 'Ej. 8' : 'Ej. 5' }}" class="field-input" autocomplete="off">
        </div>
    </div>

    <p class="mt-3 text-sm text-stone-500">
        @if ($mode === 'inverse')
            Planteamiento: si <strong>A</strong> corresponde a <strong>B</strong>, entonces <strong>C</strong> corresponde a <strong>X</strong> (magnitudes inversamente proporcionales).
        @else
            Planteamiento: <strong>A</strong> es a <strong>B</strong> como <strong>C</strong> es a <strong>X</strong>.
        @endif
    </p>

    <div class="relative mt-6 overflow-hidden rounded-2xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
        <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative">
            @if ($result['error'])
                <p class="flex items-center gap-2 text-sm font-medium text-rose-300">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-rose-400/15 text-rose-300">!</span>
                    {{ $result['error'] }}
                </p>
            @else
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Resultado · X</p>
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

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-stone-200 bg-white p-5">
            <h3 class="text-sm font-semibold text-stone-900">Regla de tres directa</h3>
            <p class="mt-1.5 text-sm leading-6 text-stone-600">Cuando una magnitud aumenta, la otra también aumenta en la misma proporción. Se multiplica en cruz y se divide entre el valor conocido.</p>
            <p class="mt-2 rounded-lg bg-stone-100 px-3 py-1.5 font-mono text-xs text-stone-700">X = (B × C) ÷ A</p>
            <p class="mt-2 text-xs leading-5 text-stone-500">Ejemplo: si 2 kg cuestan 6 €, entonces 5 kg cuestan X = (6 × 5) ÷ 2 = 15 €.</p>
        </div>
        <div class="rounded-2xl border border-stone-200 bg-white p-5">
            <h3 class="text-sm font-semibold text-stone-900">Regla de tres inversa</h3>
            <p class="mt-1.5 text-sm leading-6 text-stone-600">Cuando una magnitud aumenta, la otra disminuye en la misma proporción. Se multiplican los dos valores conocidos y se divide entre el tercero.</p>
            <p class="mt-2 rounded-lg bg-stone-100 px-3 py-1.5 font-mono text-xs text-stone-700">X = (A × B) ÷ C</p>
            <p class="mt-2 text-xs leading-5 text-stone-500">Ejemplo: si 4 obreros tardan 6 días, 8 obreros tardarán X = (4 × 6) ÷ 8 = 3 días.</p>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El cálculo se realiza al instante y no guardamos los valores.
    </p>
</div>
