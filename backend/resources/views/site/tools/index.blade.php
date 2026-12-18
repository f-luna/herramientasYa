@extends('layouts.public')

@php
    $isCategory = $activeCategory !== null;
    $pageTitle = match (true) {
        $isCategory => ($activeCategory->meta_title ?: $activeCategory->name.' | HerramientasYa'),
        $search !== '' => 'Resultados para "'.$search.'" | HerramientasYa',
        default => 'Todas las herramientas | HerramientasYa',
    };
    $pageDescription = match (true) {
        $isCategory => ($activeCategory->meta_description ?: $activeCategory->description),
        $search !== '' => 'Herramientas gratuitas relacionadas con "'.$search.'" en HerramientasYa.',
        default => 'Explora todas las herramientas digitales gratuitas de HerramientasYa: calculadoras, conversores, texto, seguridad y desarrollo.',
    };
    $canonical = $isCategory ? route('categories.show', $activeCategory) : route('tools.index');
    $formAction = $isCategory ? route('categories.show', $activeCategory) : route('tools.index');
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical', $canonical)
@section('robots', $search !== '' ? 'noindex, follow' : 'index, follow')

@section('content')
    <section class="border-b border-stone-200/70 bg-white">
        <div class="site-container py-9 sm:py-12">
            <nav class="flex flex-wrap items-center gap-1.5 text-sm text-stone-500" aria-label="Migas de pan">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 transition hover:text-amber-700">
                    <x-ui.icon name="home" class="h-4 w-4"/> Inicio
                </a>
                <x-ui.icon name="chevron-right" class="h-3.5 w-3.5 text-stone-300"/>
                @if ($isCategory)
                    <a href="{{ route('tools.index') }}" class="transition hover:text-amber-700">Herramientas</a>
                    <x-ui.icon name="chevron-right" class="h-3.5 w-3.5 text-stone-300"/>
                    <span class="font-medium text-stone-800">{{ $activeCategory->name }}</span>
                @else
                    <span class="font-medium text-stone-800">Herramientas</span>
                @endif
            </nav>

            <div class="mt-6 grid gap-7 lg:grid-cols-[minmax(0,1fr)_24rem] lg:items-end">
                <div class="max-w-3xl">
                    @if ($isCategory)
                        <span class="inline-flex items-center gap-2 rounded-full border border-amber-200/80 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">
                            <x-ui.icon :name="$activeCategory->icon ?: 'squares-2x2'" class="h-4 w-4 text-amber-600"/>
                            Categoría
                        </span>
                        <h1 class="mt-4 text-3xl font-semibold tracking-tight text-stone-950 sm:text-4xl">{{ $activeCategory->name }}</h1>
                        <p class="mt-3 max-w-2xl text-base leading-7 text-stone-600">{{ $activeCategory->description }}</p>
                    @elseif ($search !== '')
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-600">Búsqueda</p>
                        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-stone-950 sm:text-4xl">Resultados para «{{ $search }}»</h1>
                        <p class="mt-3 text-base leading-7 text-stone-600">Herramientas gratuitas que coinciden con tu búsqueda.</p>
                    @else
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-600">Catálogo completo</p>
                        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-stone-950 sm:text-4xl">Todas las herramientas</h1>
                        <p class="mt-3 max-w-2xl text-base leading-7 text-stone-600">Utilidades digitales gratuitas, rápidas y sin registro para tus tareas diarias.</p>
                    @endif
                </div>

                <form action="{{ $formAction }}" method="GET" role="search" class="w-full">
                    <label for="catalog-search" class="field-label">Buscar herramienta</label>
                    <div class="flex items-center gap-1 rounded-xl border border-stone-200 bg-white p-1 shadow-sm transition focus-within:border-amber-300 focus-within:ring-4 focus-within:ring-amber-100">
                        <x-ui.icon name="search" class="ml-2.5 h-4 w-4 shrink-0 text-stone-400"/>
                        <input
                            id="catalog-search"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            placeholder="{{ $isCategory ? 'Buscar en '.$activeCategory->name.'...' : 'Buscar herramientas...' }}"
                            class="min-w-0 flex-1 bg-transparent px-2 py-2 text-sm text-stone-950 outline-none placeholder:text-stone-400"
                            autocomplete="off"
                        >
                        <button type="submit" class="btn-accent px-3 py-2 text-xs sm:px-4">
                            Buscar
                        </button>
                    </div>
                </form>
            </div>

            <div class="no-scrollbar mt-7 flex items-center gap-2 overflow-x-auto pb-1">
                <a href="{{ route('tools.index') }}" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ ! $isCategory ? 'bg-stone-950 text-white shadow-sm' : 'border border-stone-200 bg-white text-stone-600 hover:border-amber-300 hover:text-amber-700' }}">
                    Todas
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('categories.show', $category) }}" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ $isCategory && $activeCategory->is($category) ? 'bg-stone-950 text-white shadow-sm' : 'border border-stone-200 bg-white text-stone-600 hover:border-amber-300 hover:text-amber-700' }}">
                        {{ $category->name }}
                        <span class="ml-1 text-xs {{ $isCategory && $activeCategory->is($category) ? 'text-stone-300' : 'text-stone-400' }}">{{ $category->tools_count }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-10 sm:py-12">
        <div class="site-container">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm font-medium text-stone-500">
                    {{ $tools->total() }} {{ $tools->total() === 1 ? 'herramienta encontrada' : 'herramientas encontradas' }}
                    @if ($search !== '')
                        <span class="text-stone-400">·</span> Búsqueda: <span class="font-semibold text-stone-700">{{ $search }}</span>
                    @endif
                </p>
                @if ($search !== '')
                    <a href="{{ $isCategory ? route('categories.show', $activeCategory) : route('tools.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 transition hover:text-amber-800">
                        <x-ui.icon name="x-mark" class="h-4 w-4"/> Limpiar búsqueda
                    </a>
                @endif
            </div>

            @if ($tools->isEmpty())
                <div class="mt-8 rounded-3xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center shadow-sm">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-stone-100 text-stone-500">
                        <x-ui.icon name="search" class="h-7 w-7"/>
                    </span>
                    <h2 class="mt-5 text-xl font-semibold tracking-tight text-stone-950">No encontramos herramientas</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-stone-600">
                        @if ($search !== '')
                            Prueba con otras palabras o revisa todo el catálogo disponible.
                        @else
                            Todavía no hay herramientas publicadas en esta sección.
                        @endif
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ $isCategory ? route('categories.show', $activeCategory) : route('tools.index') }}" class="btn-dark">Ver todo</a>
                        <a href="{{ route('contact') }}" class="btn-ghost">Sugerir herramienta</a>
                    </div>
                </div>
            @else
                <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($tools as $tool)
                        <x-tool-card :tool="$tool" :featured="$tool->is_featured"/>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $tools->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
