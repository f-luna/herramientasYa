<div x-data="apaCitationGenerator()" class="mx-auto max-w-5xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Generador de citas bibliográficas APA</h2>
            <p class="mt-1 text-sm text-stone-500">Crea referencias en formato APA 7 para libros, artículos y páginas web listas para copiar.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="space-y-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <label for="apa-type" class="field-label">Tipo de referencia</label>
                <select id="apa-type" x-model="type" class="field-input">
                    <option value="book">Libro</option>
                    <option value="article">Artículo de revista</option>
                    <option value="webpage">Página web</option>
                </select>
            </div>

            <div>
                <label for="apa-authors" class="field-label">Autores</label>
                <textarea id="apa-authors" rows="3" x-model="authors" placeholder="García, Juan&#10;Pérez, Ana María" class="field-input resize-y text-sm"></textarea>
                <p class="mt-1 text-xs text-stone-500">Un autor por línea con formato <strong>Apellido, Nombre</strong>. Para instituciones escribe el nombre completo.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-[8rem_minmax(0,1fr)]">
                <div>
                    <label for="apa-year" class="field-label">Año</label>
                    <input id="apa-year" type="text" x-model="year" maxlength="5" placeholder="2024" class="field-input font-mono" autocomplete="off">
                </div>
                <div>
                    <label for="apa-title" class="field-label">Título</label>
                    <input id="apa-title" type="text" x-model="title" class="field-input">
                </div>
            </div>

            <div x-show="type === 'book'" class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="apa-edition" class="field-label">Edición (opcional)</label>
                    <input id="apa-edition" type="text" x-model="edition" placeholder="2" class="field-input">
                </div>
                <div>
                    <label for="apa-publisher" class="field-label">Editorial</label>
                    <input id="apa-publisher" type="text" x-model="publisher" class="field-input">
                </div>
                <div class="sm:col-span-2">
                    <label for="apa-book-url" class="field-label">URL (opcional)</label>
                    <input id="apa-book-url" type="text" x-model="url" spellcheck="false" placeholder="https://..." class="field-input font-mono text-sm">
                </div>
            </div>

            <div x-show="type === 'article'" class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="apa-journal" class="field-label">Revista o publicación</label>
                    <input id="apa-journal" type="text" x-model="journal" class="field-input">
                </div>
                <div>
                    <label for="apa-volume" class="field-label">Volumen (opcional)</label>
                    <input id="apa-volume" type="text" x-model="volume" class="field-input">
                </div>
                <div>
                    <label for="apa-issue" class="field-label">Número (opcional)</label>
                    <input id="apa-issue" type="text" x-model="issue" class="field-input">
                </div>
                <div>
                    <label for="apa-pages" class="field-label">Páginas (opcional)</label>
                    <input id="apa-pages" type="text" x-model="pages" placeholder="45-67" class="field-input">
                </div>
                <div>
                    <label for="apa-doi" class="field-label">DOI (opcional)</label>
                    <input id="apa-doi" type="text" x-model="doi" placeholder="10.1234/abc" class="field-input font-mono text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label for="apa-article-url" class="field-label">URL (si no hay DOI)</label>
                    <input id="apa-article-url" type="text" x-model="url" spellcheck="false" placeholder="https://..." class="field-input font-mono text-sm">
                </div>
            </div>

            <div x-show="type === 'webpage'" class="space-y-4">
                <div>
                    <label for="apa-site" class="field-label">Nombre del sitio (opcional)</label>
                    <input id="apa-site" type="text" x-model="siteName" class="field-input">
                </div>
                <div>
                    <label for="apa-web-url" class="field-label">URL de la página</label>
                    <input id="apa-web-url" type="text" x-model="url" spellcheck="false" placeholder="https://..." class="field-input font-mono text-sm">
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
                <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
                <div class="relative">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Referencia APA</p>
                        <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold text-stone-200 transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40" x-on:click="copy()" x-bind:disabled="!! result.error || ! result.text" x-text="copied ? 'Copiado' : 'Copiar cita'"></button>
                    </div>

                    <p x-show="result.error" x-cloak x-text="result.error" class="mt-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200"></p>

                    <div x-show="! result.error && result.html" x-cloak x-html="result.html" class="mt-4 rounded-xl border border-white/10 bg-white/[0.03] p-4 text-sm leading-7 text-stone-100 [&_em]:italic"></div>
                </div>
            </div>

            <div class="rounded-2xl border border-amber-200 bg-amber-50/70 px-4 py-3 text-xs leading-5 text-amber-900">
                Referencia orientativa de APA 7. Revisa autores, año, título, cursivas, DOI o URL antes de entregar un trabajo académico; las reglas pueden variar según la institución.
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        La cita se genera en tu navegador y no se guardan los datos introducidos.
    </p>
</div>
