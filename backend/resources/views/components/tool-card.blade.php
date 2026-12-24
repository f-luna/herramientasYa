@props(['tool', 'featured' => false])

@php
    $accent = match ($tool->category?->slug) {
        'matematicas' => 'from-amber-400 to-orange-500',
        'conversores' => 'from-sky-400 to-blue-500',
        'texto' => 'from-emerald-400 to-teal-500',
        'seguridad' => 'from-rose-400 to-red-500',
        'desarrollo' => 'from-violet-400 to-purple-500',
        'productividad' => 'from-teal-400 to-cyan-500',
        'estudiantes' => 'from-blue-400 to-indigo-500',
        default => 'from-stone-400 to-stone-500',
    };
    $icon = $tool->category?->icon ?: 'squares-2x2';
@endphp

<article {{ $attributes->merge(['class' => 'group relative flex h-full flex-col rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-amber-200 hover:shadow-xl hover:shadow-amber-900/5']) }}>
    <div class="mb-5 flex items-start justify-between gap-3">
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-linear-to-br {{ $accent }} text-white shadow-sm">
            <x-ui.icon :name="$icon" class="h-6 w-6"/>
        </div>
        @if ($featured)
            <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-[0.7rem] font-semibold uppercase tracking-wide text-amber-700 ring-1 ring-amber-200/70">
                <x-ui.icon name="sparkles" class="h-3.5 w-3.5"/> Destacada
            </span>
        @endif
    </div>

    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">{{ $tool->category?->name }}</p>
    <h3 class="mt-2 text-lg font-semibold tracking-tight text-stone-950 transition group-hover:text-amber-700">
        <a href="{{ route('tools.show', $tool) }}" class="after:absolute after:inset-0">{{ $tool->name }}</a>
    </h3>
    <p class="mt-2 flex-1 text-sm leading-6 text-stone-600">{{ \Illuminate\Support\Str::limit($tool->short_description, 120) }}</p>

    <div class="mt-6 flex items-center justify-between border-t border-stone-100 pt-4">
        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Gratis
        </span>
        <span class="inline-flex items-center gap-1 text-sm font-semibold text-stone-900 transition group-hover:text-amber-700">
            Usar <x-ui.icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-0.5"/>
        </span>
    </div>
</article>
