@extends('layouts.public')

@section('title', 'HerramientasYa — Herramientas digitales gratuitas online')
@section('meta_description', 'Calculadoras, conversores, fechas, productividad, PDF e imágenes online gratuitas para estudiantes, profesionales y desarrolladores. Sin registro y al instante.')
@section('canonical', route('home'))

@push('meta')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'HerramientasYa',
            'url' => route('home'),
            'description' => 'Calculadoras, conversores, fechas, productividad, PDF e imágenes gratuitas y online para estudiantes, profesionales y desarrolladores.',
            'inLanguage' => 'es',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('tools.index').'?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    <section class="relative overflow-hidden">
        <div class="bg-grid-soft pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -top-32 left-1/2 h-96 w-[44rem] -translate-x-1/2 rounded-full bg-amber-300/35 blur-3xl"></div>
        <div class="pointer-events-none absolute right-[8%] top-40 h-56 w-56 rounded-full bg-orange-200/40 blur-3xl"></div>

        <div class="site-container relative pb-16 pt-14 sm:pb-20 sm:pt-20 lg:pb-24 lg:pt-24">
            <div class="mx-auto max-w-3xl text-center">
                <span class="animate-fade-up inline-flex items-center gap-2 rounded-full border border-amber-200/80 bg-white/80 px-4 py-1.5 text-xs font-semibold text-amber-800 shadow-sm backdrop-blur">
                    <x-ui.icon name="sparkles" class="h-4 w-4 text-amber-500"/>
                    Herramientas gratuitas, sin registro
                </span>

                <h1 class="animate-fade-up mt-6 text-balance text-4xl font-semibold tracking-[-0.03em] text-stone-950 sm:text-5xl lg:text-6xl" style="animation-delay: 80ms">
                    Resuelve en segundos con <span class="text-gradient">herramientas digitales</span> gratuitas.
                </h1>

                <p class="animate-fade-up mx-auto mt-6 max-w-2xl text-pretty text-base leading-7 text-stone-600 sm:text-lg" style="animation-delay: 140ms">
                    Calculadoras, fechas, productividad, PDF, imágenes y herramientas para estudiantes. Entra, usa y listo.
                </p>

                <form action="{{ route('tools.index') }}" method="GET" role="search" class="animate-fade-up mx-auto mt-9 max-w-2xl" style="animation-delay: 200ms">
                    <div class="flex items-center gap-1 rounded-2xl border border-stone-200/90 bg-white p-1.5 shadow-xl shadow-amber-900/5 transition focus-within:border-amber-300 focus-within:ring-4 focus-within:ring-amber-100">
                        <x-ui.icon name="search" class="ml-3 h-5 w-5 shrink-0 text-stone-400"/>
                        <label for="hero-search" class="sr-only">Buscar herramienta</label>
                        <input
                            id="hero-search"
                            name="q"
                            type="search"
                            placeholder="Busca notas, tabla periódica, fechas, PDF..."
                            class="min-w-0 flex-1 bg-transparent px-2 py-2.5 text-sm text-stone-950 outline-none placeholder:text-stone-400 sm:px-3 sm:text-base"
                            autocomplete="off"
                        >
                        <button type="submit" class="btn-accent shrink-0 px-4 sm:px-5">
                            Buscar
                        </button>
                    </div>
                </form>

                <div class="animate-fade-up mt-5 flex flex-wrap items-center justify-center gap-2 text-xs text-stone-500" style="animation-delay: 260ms">
                    <span class="font-medium text-stone-400">Populares:</span>
                    @foreach (['calculadora de notas', 'tabla periódica', 'citas apa', 'calculadora de fechas', 'pomodoro', 'unir pdf'] as $term)
                        <a href="{{ route('tools.index', ['q' => $term]) }}" class="rounded-full border border-stone-200 bg-white/75 px-3 py-1 font-medium text-stone-600 transition hover:border-amber-300 hover:bg-white hover:text-amber-700">
                            {{ $term }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="mx-auto mt-14 grid max-w-4xl gap-4 sm:grid-cols-3">
                <div class="flex items-center gap-4 rounded-2xl border border-stone-200/80 bg-white/80 p-4 shadow-sm backdrop-blur">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <x-ui.icon name="check-circle" class="h-6 w-6"/>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-stone-950">Sin registro</p>
                        <p class="mt-0.5 text-xs leading-5 text-stone-500">Úsalas de forma anónima.</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-2xl border border-stone-200/80 bg-white/80 p-4 shadow-sm backdrop-blur">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <x-ui.icon name="bolt" class="h-6 w-6"/>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-stone-950">Al instante</p>
                        <p class="mt-0.5 text-xs leading-5 text-stone-500">Resultados mientras escribes.</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-2xl border border-stone-200/80 bg-white/80 p-4 shadow-sm backdrop-blur">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                        <x-ui.icon name="shield-check" class="h-6 w-6"/>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-stone-950">Privadas</p>
                        <p class="mt-0.5 text-xs leading-5 text-stone-500">No guardamos lo que escribes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-20">
        <div class="site-container">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-600">Selección de HerramientasYa</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight text-stone-950 sm:text-4xl">Herramientas destacadas</h2>
                    <p class="mt-3 text-base leading-7 text-stone-600">Las utilidades más prácticas para resolver tareas cotidianas sin complicaciones.</p>
                </div>
                <a href="{{ route('tools.index') }}" class="btn-ghost self-start sm:self-auto">
                    Ver todas <x-ui.icon name="arrow-right" class="h-4 w-4"/>
                </a>
            </div>

            <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($featuredTools as $tool)
                    <x-tool-card :tool="$tool" featured />
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-stone-300 bg-white p-10 text-center text-sm text-stone-500">
                        Muy pronto publicaremos herramientas destacadas.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="border-y border-stone-200/70 bg-stone-100/70 py-14 sm:py-20">
        <div class="site-container">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-600">Explora por categoría</p>
                <h2 class="mt-2 text-3xl font-semibold tracking-tight text-stone-950 sm:text-4xl">Encuentra lo que necesitas</h2>
                <p class="mt-3 text-base leading-7 text-stone-600">Organizadas por tipo de tarea para que llegues al resultado sin rodeos.</p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categories as $category)
                    @php
                        $accent = match ($category->slug) {
                            'matematicas' => 'from-amber-400 to-orange-500',
                            'conversores' => 'from-sky-400 to-blue-500',
                            'texto' => 'from-emerald-400 to-teal-500',
                            'seguridad' => 'from-rose-400 to-red-500',
                            'desarrollo' => 'from-violet-400 to-purple-500',
                            'productividad' => 'from-teal-400 to-cyan-500',
                            'estudiantes' => 'from-blue-400 to-indigo-500',
                            default => 'from-stone-400 to-stone-500',
                        };
                    @endphp
                    <a href="{{ route('categories.show', $category) }}" class="group flex flex-col rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-amber-200 hover:shadow-xl hover:shadow-amber-900/5">
                        <div class="flex items-start justify-between gap-3">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-linear-to-br {{ $accent }} text-white shadow-sm">
                                <x-ui.icon :name="$category->icon ?: 'squares-2x2'" class="h-6 w-6"/>
                            </span>
                            <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-semibold text-stone-600">
                                {{ $category->tools_count }} {{ $category->tools_count === 1 ? 'herramienta' : 'herramientas' }}
                            </span>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold tracking-tight text-stone-950 transition group-hover:text-amber-700">{{ $category->name }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-6 text-stone-600">{{ $category->description }}</p>
                        <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-stone-900 transition group-hover:text-amber-700">
                            Explorar categoría <x-ui.icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-0.5"/>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @if ($recentTools->isNotEmpty())
        <section class="py-14 sm:py-20">
            <div class="site-container">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-600">Recién publicadas</p>
                        <h2 class="mt-2 text-3xl font-semibold tracking-tight text-stone-950 sm:text-4xl">Nuevas utilidades</h2>
                        <p class="mt-3 text-base leading-7 text-stone-600">Seguimos ampliando el catálogo con herramientas prácticas y gratuitas.</p>
                    </div>
                    <a href="{{ route('tools.index') }}" class="btn-ghost self-start sm:self-auto">
                        Ver catálogo <x-ui.icon name="arrow-right" class="h-4 w-4"/>
                    </a>
                </div>

                <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($recentTools as $tool)
                        <x-tool-card :tool="$tool"/>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="pb-4 pt-2 sm:pb-8">
        <div class="site-container">
            <div class="relative overflow-hidden rounded-[2rem] bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 px-6 py-12 shadow-2xl shadow-stone-950/20 sm:px-12 sm:py-14">
                <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-amber-400/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 left-1/4 h-64 w-64 rounded-full bg-orange-500/10 blur-3xl"></div>
                <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-amber-300">
                            <x-ui.icon name="sparkles" class="h-3.5 w-3.5"/> Tu opinión ayuda
                        </span>
                        <h2 class="mt-4 text-2xl font-semibold tracking-tight text-white sm:text-3xl">¿Falta alguna herramienta que necesitas?</h2>
                        <p class="mt-3 text-base leading-7 text-stone-300">Cuéntanos qué te gustaría calcular, convertir o generar. Leemos cada mensaje.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('contact') }}" class="btn-accent">
                            <x-ui.icon name="envelope" class="h-4 w-4"/> Escríbenos
                        </a>
                        <a href="{{ route('tools.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-white/25 hover:bg-white/10">
                            Explorar catálogo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
