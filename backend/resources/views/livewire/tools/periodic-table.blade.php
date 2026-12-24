<div x-data="periodicTable()" class="mx-auto max-w-7xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Tabla periódica interactiva</h2>
        <p class="mt-1 text-sm text-stone-500">Consulta los 118 elementos químicos: busca por nombre, símbolo o número y filtra por categoría.</p>
    </div>

    <div class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
        <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_14rem_auto] sm:items-end">
            <div>
                <label for="periodic-search" class="field-label">Buscar elemento</label>
                <input id="periodic-search" type="search" x-model="query" placeholder="Hidrógeno, Fe, 26..." class="field-input" autocomplete="off">
            </div>
            <div>
                <label for="periodic-category" class="field-label">Categoría</label>
                <select id="periodic-category" x-model="category" class="field-input">
                    <option value="all">Todas las categorías</option>
                    <template x-for="cat in categories" :key="cat">
                        <option x-bind:value="cat" x-text="categoryLabels[cat]"></option>
                    </template>
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-600" x-text="filteredCount + ' de 118 elementos'"></span>
                <button type="button" class="rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="clearFilters()">Limpiar</button>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap gap-2">
            <template x-for="cat in categories" :key="cat">
                <button type="button" class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold transition" x-bind:class="category === cat ? 'border-stone-900 bg-stone-950 text-white' : 'border-stone-200 bg-white text-stone-600 hover:border-amber-300'" x-on:click="category = category === cat ? 'all' : cat">
                    <span class="h-2.5 w-2.5 rounded-sm border border-black/10" x-bind:class="categoryClass(cat)"></span>
                    <span x-text="categoryLabels[cat]"></span>
                </button>
            </template>
        </div>
    </div>

    <p x-show="filteredCount === 0" class="mt-4 rounded-xl bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">No se encontraron elementos con esos filtros.</p>

    <div class="mt-5 rounded-2xl border border-stone-200/80 bg-stone-100/70 p-4 shadow-sm sm:p-5">
        <div class="overflow-x-auto pb-2">
            <div class="grid min-w-[64rem] grid-cols-[repeat(18,minmax(3rem,1fr))] grid-rows-[repeat(7,minmax(3.25rem,auto))] gap-1.5">
                <template x-for="element in mainElements" :key="element.number">
                    <button
                        type="button"
                        class="flex aspect-square min-h-13 flex-col items-center justify-center rounded-xl border p-1 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                        x-bind:class="elementClass(element)"
                        x-bind:style="'grid-column: ' + element.group + '; grid-row: ' + element.period"
                        x-bind:title="element.name + ' (' + element.symbol + ')'"
                        x-on:click="selectElement(element)"
                    >
                        <span class="self-start text-[0.55rem] font-semibold leading-none opacity-70" x-text="element.number"></span>
                        <span class="mt-0.5 text-sm font-bold leading-none sm:text-base" x-text="element.symbol"></span>
                        <span class="mt-1 hidden w-full truncate text-center text-[0.5rem] leading-tight xl:block" x-text="element.name"></span>
                    </button>
                </template>
            </div>

            <div class="mt-4 space-y-2 min-w-[52rem] max-w-[52rem]">
                <div>
                    <p class="mb-1 text-[0.65rem] font-semibold uppercase tracking-wide text-stone-500">Lantánidos</p>
                    <div class="grid grid-cols-[repeat(15,minmax(3rem,1fr))] gap-1.5">
                        <template x-for="element in lanthanides" :key="element.number">
                            <button
                                type="button"
                                class="flex aspect-square min-h-13 flex-col items-center justify-center rounded-xl border p-1 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                                x-bind:class="elementClass(element)"
                                x-bind:title="element.name + ' (' + element.symbol + ')'"
                                x-on:click="selectElement(element)"
                            >
                                <span class="self-start text-[0.55rem] font-semibold leading-none opacity-70" x-text="element.number"></span>
                                <span class="mt-0.5 text-sm font-bold leading-none sm:text-base" x-text="element.symbol"></span>
                            </button>
                        </template>
                    </div>
                </div>
                <div>
                    <p class="mb-1 text-[0.65rem] font-semibold uppercase tracking-wide text-stone-500">Actínidos</p>
                    <div class="grid grid-cols-[repeat(15,minmax(3rem,1fr))] gap-1.5">
                        <template x-for="element in actinides" :key="element.number">
                            <button
                                type="button"
                                class="flex aspect-square min-h-13 flex-col items-center justify-center rounded-xl border p-1 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                                x-bind:class="elementClass(element)"
                                x-bind:title="element.name + ' (' + element.symbol + ')'"
                                x-on:click="selectElement(element)"
                            >
                                <span class="self-start text-[0.55rem] font-semibold leading-none opacity-70" x-text="element.number"></span>
                                <span class="mt-0.5 text-sm font-bold leading-none sm:text-base" x-text="element.symbol"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="relative mt-5 overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative grid gap-6 sm:grid-cols-[8rem_minmax(0,1fr)] sm:items-center">
            <div class="flex flex-col items-center justify-center rounded-2xl border border-white/10 bg-white/5 p-4 text-center">
                <span class="text-xs font-semibold text-amber-300" x-text="selectedElement.number"></span>
                <span class="mt-1 text-5xl font-bold tracking-tight text-white" x-text="selectedElement.symbol"></span>
                <span class="mt-2 text-sm font-medium text-stone-300" x-text="selectedElement.name"></span>
            </div>
            <div>
                <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold" x-bind:class="categoryClass(selectedElement.category)" x-text="categoryLabel(selectedElement.category)"></span>
                <h3 class="mt-3 text-2xl font-semibold tracking-tight text-white" x-text="selectedElement.name + ' (' + selectedElement.symbol + ')'"></h3>
                <dl class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3">
                        <dt class="text-xs text-stone-400">Número atómico</dt>
                        <dd class="mt-1 font-mono text-lg font-semibold text-white" x-text="selectedElement.number"></dd>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3">
                        <dt class="text-xs text-stone-400">Masa atómica</dt>
                        <dd class="mt-1 font-mono text-lg font-semibold text-white" x-text="String(selectedElement.mass).replace('.', ',')"></dd>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3">
                        <dt class="text-xs text-stone-400">Grupo</dt>
                        <dd class="mt-1 font-mono text-lg font-semibold text-white" x-text="selectedElement.group ?? '—'"></dd>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3">
                        <dt class="text-xs text-stone-400">Periodo</dt>
                        <dd class="mt-1 font-mono text-lg font-semibold text-white" x-text="selectedElement.period"></dd>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3">
                        <dt class="text-xs text-stone-400">Bloque</dt>
                        <dd class="mt-1 font-mono text-lg font-semibold uppercase text-white" x-text="selectedElement.block"></dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        Tabla periódica estática de los 118 elementos en tu navegador, sin peticiones externas ni persistencia.
    </p>
</div>
