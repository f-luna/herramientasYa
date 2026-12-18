@props(['light' => false])

<a
    href="{{ route('home') }}"
    {{ $attributes->merge(['class' => 'group inline-flex items-center gap-2.5']) }}
    aria-label="HerramientasYa - Inicio"
>
    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-stone-950 shadow-sm ring-1 ring-stone-900/10 transition duration-300 group-hover:-rotate-3">
        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 text-amber-400" aria-hidden="true">
            <path d="M13.5 2.75 5.25 13.25h5.1L9.75 21.25 19 10.4h-5.25l-.25-7.65Z" fill="currentColor"/>
        </svg>
    </span>
    <span class="text-[1.075rem] font-semibold tracking-tight {{ $light ? 'text-white' : 'text-stone-950' }}">
        Herramientas<span class="{{ $light ? 'text-amber-400' : 'text-amber-600' }}">Ya</span>
    </span>
</a>
