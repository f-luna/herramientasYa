@extends('layouts.public')

@section('title', 'Contacto | HerramientasYa')
@section('meta_description', 'Sugiere una herramienta, reporta un error o propón una colaboración. Escríbenos en HerramientasYa.')
@section('canonical', route('contact'))

@push('meta')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => 'Contacto | HerramientasYa',
            'url' => route('contact'),
            'inLanguage' => 'es',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    <section class="relative overflow-hidden">
        <div class="bg-grid-soft pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -top-24 right-[10%] h-72 w-72 rounded-full bg-amber-300/35 blur-3xl"></div>

        <div class="site-container relative py-12 sm:py-16 lg:py-20">
            <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)] lg:gap-14">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-200/80 bg-white/80 px-3.5 py-1.5 text-xs font-semibold text-amber-800 shadow-sm backdrop-blur">
                        <x-ui.icon name="envelope" class="h-4 w-4 text-amber-500"/> Contacto
                    </span>
                    <h1 class="mt-5 text-balance text-3xl font-semibold tracking-[-0.03em] text-stone-950 sm:text-4xl lg:text-5xl">
                        ¿Hablamos? Tu idea puede ser la <span class="text-gradient">próxima herramienta</span>.
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-stone-600 sm:text-lg">
                        ¿Echas de menos una utilidad, encontraste un error o quieres proponer una colaboración? Escríbenos y lo revisaremos.
                    </p>

                    <div class="mt-8 space-y-3">
                        <div class="flex items-start gap-4 rounded-2xl border border-stone-200/80 bg-white/85 p-4 shadow-sm backdrop-blur">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <x-ui.icon name="sparkles" class="h-5 w-5"/>
                            </span>
                            <div>
                                <h2 class="text-sm font-semibold text-stone-950">Sugiere una herramienta</h2>
                                <p class="mt-1 text-sm leading-6 text-stone-600">Cuéntanos qué te gustaría calcular, convertir o generar.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 rounded-2xl border border-stone-200/80 bg-white/85 p-4 shadow-sm backdrop-blur">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                                <x-ui.icon name="shield-check" class="h-5 w-5"/>
                            </span>
                            <div>
                                <h2 class="text-sm font-semibold text-stone-950">Reporta un error</h2>
                                <p class="mt-1 text-sm leading-6 text-stone-600">Si algo no funciona como esperabas, indícanos qué pasó.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 rounded-2xl border border-stone-200/80 bg-white/85 p-4 shadow-sm backdrop-blur">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                <x-ui.icon name="bolt" class="h-5 w-5"/>
                            </span>
                            <div>
                                <h2 class="text-sm font-semibold text-stone-950">Propón una colaboración</h2>
                                <p class="mt-1 text-sm leading-6 text-stone-600">Ideas, contenidos o mejoras para seguir ampliando el catálogo.</p>
                            </div>
                        </div>
                    </div>

                    <p class="mt-6 flex items-center gap-2 text-xs leading-5 text-stone-500">
                        <x-ui.icon name="lock-closed" class="h-4 w-4 shrink-0 text-stone-400"/>
                        Solo usamos tu correo para responderte. No compartimos tus datos.
                    </p>
                </div>

                <div class="lg:sticky lg:top-24">
                    <livewire:contact-form/>
                </div>
            </div>
        </div>
    </section>
@endsection
