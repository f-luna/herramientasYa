@extends('layouts.public')

@php
    $category = $tool->category;
    $pageTitle = $tool->metaTitle();
    $pageDescription = $tool->metaDescription();
    $canonical = route('tools.show', $tool);
    $coverUrl = $tool->coverUrl();
    $howToUse = $tool->renderedHowToUse();
    $breadcrumbs = [
        ['name' => 'Inicio', 'url' => route('home')],
        ['name' => 'Herramientas', 'url' => route('tools.index')],
        ['name' => $category->name, 'url' => route('categories.show', $category)],
        ['name' => $tool->name, 'url' => $canonical],
    ];
    $jsonLd = [
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => $tool->name,
            'description' => $pageDescription,
            'url' => $canonical,
            'applicationCategory' => 'UtilitiesApplication',
            'operatingSystem' => 'Any',
            'inLanguage' => 'es',
            'isAccessibleForFree' => true,
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($breadcrumbs)->values()->map(fn (array $breadcrumb, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $breadcrumb['name'],
                'item' => $breadcrumb['url'],
            ])->all(),
        ],
    ];
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical', $canonical)
@section('og_type', 'article')

@push('meta')
    @if ($coverUrl)
        <meta property="og:image" content="{{ $coverUrl }}">
    @endif
    <script type="application/ld+json">
        {!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    <section class="relative overflow-hidden border-b border-stone-200/70 bg-white">
        <div class="bg-grid-soft pointer-events-none absolute inset-0 opacity-70"></div>
        <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-amber-200/40 blur-3xl"></div>

        <div class="site-container relative py-8 sm:py-10">
            <nav class="flex flex-wrap items-center gap-1.5 text-sm text-stone-500" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 transition hover:text-amber-700">
                    <x-ui.icon name="home" class="h-4 w-4"/> Inicio
                </a>
                @foreach (array_slice($breadcrumbs, 1) as $breadcrumb)
                    <x-ui.icon name="chevron-right" class="h-3.5 w-3.5 text-stone-300"/>
                    @if ($loop->last)
                        <span class="font-medium text-stone-800">{{ $breadcrumb['name'] }}</span>
                    @else
                        <a href="{{ $breadcrumb['url'] }}" class="transition hover:text-amber-700">{{ $breadcrumb['name'] }}</a>
                    @endif
                @endforeach
            </nav>

            <div class="mt-6 max-w-4xl">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('categories.show', $category) }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-3 py-1 text-xs font-semibold text-stone-700 shadow-sm transition hover:border-amber-300 hover:text-amber-700">
                        <x-ui.icon :name="$category->icon ?: 'squares-2x2'" class="h-4 w-4 text-amber-600"/>
                        {{ $category->name }}
                    </a>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/70">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Gratis
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-600">
                        <x-ui.icon name="bolt" class="h-3.5 w-3.5 text-amber-500"/> Sin registro
                    </span>
                </div>

                <h1 class="mt-4 text-balance text-3xl font-semibold tracking-[-0.025em] text-stone-950 sm:text-4xl lg:text-5xl">{{ $tool->name }}</h1>
                <p class="mt-4 max-w-3xl text-base leading-7 text-stone-600 sm:text-lg">{{ $tool->short_description }}</p>
            </div>
        </div>
    </section>

    <section class="py-9 sm:py-12">
        <div class="site-container grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_22rem] xl:grid-cols-[minmax(0,1fr)_24rem]">
            <div class="min-w-0 space-y-6">
                <div class="rounded-3xl border border-stone-200/80 bg-white p-5 shadow-xl shadow-stone-900/5 sm:p-7 lg:p-8">
                    @livewire($toolComponent, [], key('tool-'.$tool->id))
                </div>

                <article class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm sm:p-8">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <x-ui.icon name="document-text" class="h-5 w-5"/>
                        </span>
                        <h2 class="text-xl font-semibold tracking-tight text-stone-950">Acerca de {{ $tool->name }}</h2>
                    </div>
                    <div class="prose-tool mt-5">
                        {!! $tool->renderedDescription() !!}
                    </div>
                </article>

                @if ($howToUse)
                    <article class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm sm:p-8">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                <x-ui.icon name="sparkles" class="h-5 w-5"/>
                            </span>
                            <h2 class="text-xl font-semibold tracking-tight text-stone-950">Cómo usarla</h2>
                        </div>
                        <div class="prose-tool mt-5">
                            {!! $howToUse !!}
                        </div>
                    </article>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-stone-200/80 bg-white/70 px-5 py-4 text-sm">
                    <a href="{{ route('categories.show', $category) }}" class="inline-flex items-center gap-1.5 font-semibold text-stone-700 transition hover:text-amber-700">
                        <x-ui.icon name="arrow-left" class="h-4 w-4"/> Más de {{ $category->name }}
                    </a>
                    <a href="{{ route('tools.index') }}" class="font-semibold text-amber-700 transition hover:text-amber-800">Ver todo el catálogo</a>
                </div>
            </div>

            <aside class="space-y-5 lg:sticky lg:top-24">
                <div class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm">
                    <h2 class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-400">Detalles</h2>
                    <dl class="mt-4 space-y-4 text-sm">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-stone-100 text-stone-600">
                                <x-ui.icon :name="$category->icon ?: 'squares-2x2'" class="h-4 w-4"/>
                            </span>
                            <div>
                                <dt class="text-xs font-medium text-stone-400">Categoría</dt>
                                <dd class="mt-0.5 font-semibold text-stone-900">
                                    <a href="{{ route('categories.show', $category) }}" class="transition hover:text-amber-700">{{ $category->name }}</a>
                                </dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <x-ui.icon name="check-circle" class="h-4 w-4"/>
                            </span>
                            <div>
                                <dt class="text-xs font-medium text-stone-400">Precio</dt>
                                <dd class="mt-0.5 font-semibold text-stone-900">100% gratis</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <x-ui.icon name="bolt" class="h-4 w-4"/>
                            </span>
                            <div>
                                <dt class="text-xs font-medium text-stone-400">Acceso</dt>
                                <dd class="mt-0.5 font-semibold text-stone-900">Sin registro</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                <x-ui.icon name="shield-check" class="h-4 w-4"/>
                            </span>
                            <div>
                                <dt class="text-xs font-medium text-stone-400">Privacidad</dt>
                                <dd class="mt-0.5 font-semibold text-stone-900">No guardamos tus datos</dd>
                            </div>
                        </div>
                    </dl>
                </div>

                @if ($relatedTools->isNotEmpty())
                    <div class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm">
                        <h2 class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-400">También te puede servir</h2>
                        <div class="mt-4 space-y-2.5">
                            @foreach ($relatedTools as $related)
                                <a href="{{ route('tools.show', $related) }}" class="group flex items-center gap-3 rounded-2xl border border-stone-200/70 p-3 transition hover:border-amber-200 hover:bg-amber-50/40">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-stone-100 text-stone-600 transition group-hover:bg-white group-hover:text-amber-600">
                                        <x-ui.icon :name="$related->category?->icon ?: 'squares-2x2'" class="h-5 w-5"/>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-stone-900 group-hover:text-amber-700">{{ $related->name }}</span>
                                        <span class="mt-0.5 block text-xs text-stone-500">Gratis · Sin registro</span>
                                    </span>
                                    <x-ui.icon name="chevron-right" class="h-4 w-4 shrink-0 text-stone-300 transition group-hover:text-amber-600"/>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="relative overflow-hidden rounded-3xl bg-stone-950 p-6 text-white shadow-lg">
                    <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
                    <div class="relative">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-amber-300">
                            <x-ui.icon name="sparkles" class="h-5 w-5"/>
                        </span>
                        <h2 class="mt-4 text-lg font-semibold tracking-tight">¿Necesitas otra herramienta?</h2>
                        <p class="mt-2 text-sm leading-6 text-stone-300">Cuéntanos qué te gustaría calcular o convertir y la tendremos en cuenta.</p>
                        <a href="{{ route('contact') }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-amber-300 transition hover:text-amber-200">
                            Enviar sugerencia <x-ui.icon name="arrow-right" class="h-4 w-4"/>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
