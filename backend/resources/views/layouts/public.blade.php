<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'HerramientasYa').' — Herramientas digitales gratuitas')</title>
    <meta name="description" content="@yield('meta_description', 'Calculadoras, conversores, generadores y utilidades online gratuitas para estudiantes, profesionales y desarrolladores. Sin registro.')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta name="theme-color" content="#f59e0b">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <meta property="og:site_name" content="{{ config('app.name', 'HerramientasYa') }}">
    <meta property="og:locale" content="es_ES">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', config('app.name', 'HerramientasYa').' — Herramientas digitales gratuitas')">
    <meta property="og:description" content="@yield('meta_description', 'Calculadoras, conversores, generadores y utilidades online gratuitas. Sin registro.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', config('app.name', 'HerramientasYa'))">
    <meta name="twitter:description" content="@yield('meta_description', 'Calculadoras, conversores, generadores y utilidades online gratuitas. Sin registro.')">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @livewireStyles
    @stack('meta')

    @php
        $gaMeasurementId = config('services.google.analytics_id');
        $gtmContainerId = config('services.google.tag_manager_id');
    @endphp
    @if (filled($gaMeasurementId) && preg_match('/^G-[A-Z0-9]+$/', $gaMeasurementId))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaMeasurementId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $gaMeasurementId }}');
        </script>
    @elseif (filled($gtmContainerId) && preg_match('/^GTM-[A-Z0-9]+$/', $gtmContainerId))
        <script>
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
            new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','{{ $gtmContainerId }}');
        </script>
    @endif
</head>
<body class="flex min-h-screen flex-col bg-stone-50 text-stone-900 antialiased">
    @if (filled($gtmContainerId) && preg_match('/^GTM-[A-Z0-9]+$/', $gtmContainerId))
        <noscript>
            <iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmContainerId }}"
                height="0" width="0" style="display:none;visibility:hidden"></iframe>
        </noscript>
    @endif
    <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-stone-950 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Saltar al contenido
    </a>

    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 border-b border-stone-200/70 bg-stone-50/85 backdrop-blur-xl">
        <div class="site-container flex h-16 items-center justify-between gap-4 lg:h-[4.5rem]">
            <x-brand/>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Navegación principal">
                <a href="{{ route('home') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-stone-900/5 text-stone-950' : 'text-stone-600 hover:bg-stone-900/5 hover:text-stone-950' }}">Inicio</a>
                <a href="{{ route('tools.index') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('tools.*', 'categories.*') ? 'bg-stone-900/5 text-stone-950' : 'text-stone-600 hover:bg-stone-900/5 hover:text-stone-950' }}">Herramientas</a>
                <a href="{{ route('contact') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('contact') ? 'bg-stone-900/5 text-stone-950' : 'text-stone-600 hover:bg-stone-900/5 hover:text-stone-950' }}">Contacto</a>
            </nav>

            <div class="hidden md:block">
                <a href="{{ route('tools.index') }}" class="btn-dark">
                    <x-ui.icon name="search" class="h-4 w-4"/> Explorar herramientas
                </a>
            </div>

            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-stone-200 bg-white text-stone-700 shadow-sm transition hover:border-amber-300 hover:text-amber-700 md:hidden"
                x-on:click="mobileOpen = ! mobileOpen"
                x-bind:aria-expanded="mobileOpen.toString()"
                aria-controls="mobile-menu"
                aria-label="Abrir menú"
            >
                <x-ui.icon name="menu" class="h-5 w-5" x-show="!mobileOpen"/>
                <x-ui.icon name="x-mark" class="h-5 w-5" x-show="mobileOpen" x-cloak/>
            </button>
        </div>

        <div id="mobile-menu" x-show="mobileOpen" x-cloak x-transition.origin.top class="border-t border-stone-200/70 bg-stone-50/95 backdrop-blur-xl md:hidden">
            <nav class="site-container flex flex-col gap-1 py-4" aria-label="Navegación móvil">
                <a href="{{ route('home') }}" class="rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-white text-stone-950 shadow-sm' : 'text-stone-700 hover:bg-white/70' }}">Inicio</a>
                <a href="{{ route('tools.index') }}" class="rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('tools.*', 'categories.*') ? 'bg-white text-stone-950 shadow-sm' : 'text-stone-700 hover:bg-white/70' }}">Herramientas</a>
                <a href="{{ route('contact') }}" class="rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('contact') ? 'bg-white text-stone-950 shadow-sm' : 'text-stone-700 hover:bg-white/70' }}">Contacto</a>
                <a href="{{ route('tools.index') }}" class="btn-dark mt-3 w-full">
                    <x-ui.icon name="search" class="h-4 w-4"/> Explorar herramientas
                </a>
            </nav>
        </div>
    </header>

    <main id="contenido" class="flex-1">
        @yield('content')
    </main>

    <footer class="relative mt-20 overflow-hidden bg-stone-950 text-stone-300">
        <div class="pointer-events-none absolute -top-32 right-0 h-80 w-80 rounded-full bg-amber-500/10 blur-3xl"></div>
        <div class="site-container relative grid gap-10 py-14 lg:grid-cols-[1.5fr_1fr_1fr_1.1fr]">
            <div>
                <x-brand light/>
                <p class="mt-4 max-w-sm text-sm leading-6 text-stone-400">
                    Herramientas digitales gratuitas y online para resolver cálculos, conversiones, texto y tareas técnicas en segundos.
                </p>
                <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-stone-300">
                    <x-ui.icon name="bolt" class="h-3.5 w-3.5 text-amber-400"/> Gratis, rápido y sin registro
                </div>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-white">Explorar</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="text-stone-400 transition hover:text-amber-300">Inicio</a></li>
                    <li><a href="{{ route('tools.index') }}" class="text-stone-400 transition hover:text-amber-300">Todas las herramientas</a></li>
                    <li><a href="{{ route('contact') }}" class="text-stone-400 transition hover:text-amber-300">Contacto</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-white">Categorías</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ($navCategories as $category)
                        <li><a href="{{ route('categories.show', $category) }}" class="text-stone-400 transition hover:text-amber-300">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-white">Sin complicaciones</h2>
                <ul class="mt-4 space-y-3 text-sm text-stone-400">
                    <li class="flex items-start gap-2.5"><x-ui.icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400"/> Sin crear cuenta</li>
                    <li class="flex items-start gap-2.5"><x-ui.icon name="bolt" class="mt-0.5 h-4 w-4 shrink-0 text-amber-400"/> Resultados al instante</li>
                    <li class="flex items-start gap-2.5"><x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-sky-400"/> No guardamos el uso de herramientas</li>
                </ul>
            </div>
        </div>

        <div class="site-container relative flex flex-col gap-2 border-t border-white/10 py-6 text-xs text-stone-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} HerramientasYa. Herramientas gratuitas para todos.</p>
            <p>Hecho con Laravel, Livewire y Tailwind CSS.</p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
