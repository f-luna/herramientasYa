@extends('layouts.public')

@section('title', 'Página no encontrada | HerramientasYa')
@section('meta_description', 'La página que buscas no existe o fue movida. Explora las herramientas gratuitas de HerramientasYa.')
@section('robots', 'noindex, follow')

@section('content')
    <section class="relative overflow-hidden">
        <div class="bg-grid-soft pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute left-1/2 top-0 h-72 w-[36rem] -translate-x-1/2 rounded-full bg-amber-300/30 blur-3xl"></div>

        <div class="site-container relative flex min-h-[62vh] flex-col items-center justify-center py-20 text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-amber-200/80 bg-white/80 px-3.5 py-1.5 text-xs font-semibold text-amber-800 shadow-sm backdrop-blur">
                Error 404
            </span>
            <p class="mt-6 text-6xl font-semibold tracking-tight text-stone-950 sm:text-8xl">404</p>
            <h1 class="mt-4 text-balance text-3xl font-semibold tracking-tight text-stone-950 sm:text-4xl">Esta página no existe</h1>
            <p class="mx-auto mt-4 max-w-lg text-base leading-7 text-stone-600">
                Puede que el enlace haya cambiado o que la herramienta todavía no esté publicada. Prueba desde el catálogo.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('tools.index') }}" class="btn-dark">
                    <x-ui.icon name="search" class="h-4 w-4"/> Explorar herramientas
                </a>
                <a href="{{ route('home') }}" class="btn-ghost">
                    <x-ui.icon name="home" class="h-4 w-4"/> Volver al inicio
                </a>
            </div>
        </div>
    </section>
@endsection
