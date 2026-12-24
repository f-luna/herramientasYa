<div x-data="htmlGenerator()" class="mx-auto max-w-5xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Generador de código HTML</h2>
            <p class="mt-1 text-sm text-stone-500">Crea fragmentos HTML limpios y escapados con vista previa segura en tiempo real.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="space-y-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <label for="html-template" class="field-label">Plantilla</label>
                <select id="html-template" x-model="template" class="field-input">
                    <option value="heading">Encabezado (h1–h6)</option>
                    <option value="paragraph">Párrafo</option>
                    <option value="link">Enlace</option>
                    <option value="image">Imagen</option>
                    <option value="button">Botón</option>
                    <option value="card">Tarjeta</option>
                    <option value="list">Lista</option>
                </select>
            </div>

            <template x-if="template === 'heading'">
                <div class="grid gap-4 sm:grid-cols-[8rem_minmax(0,1fr)]">
                    <div>
                        <label for="html-level" class="field-label">Nivel</label>
                        <select id="html-level" x-model="level" class="field-input">
                            <option value="h1">h1</option>
                            <option value="h2">h2</option>
                            <option value="h3">h3</option>
                            <option value="h4">h4</option>
                            <option value="h5">h5</option>
                            <option value="h6">h6</option>
                        </select>
                    </div>
                    <div>
                        <label for="html-heading-text" class="field-label">Texto</label>
                        <input id="html-heading-text" type="text" x-model="text" class="field-input">
                    </div>
                </div>
            </template>

            <template x-if="template === 'paragraph'">
                <div>
                    <label for="html-paragraph" class="field-label">Texto del párrafo</label>
                    <textarea id="html-paragraph" rows="5" x-model="text" class="field-input resize-y"></textarea>
                </div>
            </template>

            <template x-if="template === 'link'">
                <div class="space-y-4">
                    <div>
                        <label for="html-link-text" class="field-label">Texto del enlace</label>
                        <input id="html-link-text" type="text" x-model="text" class="field-input">
                    </div>
                    <div>
                        <label for="html-link-href" class="field-label">URL (href)</label>
                        <input id="html-link-href" type="text" x-model="href" spellcheck="false" class="field-input font-mono text-sm">
                    </div>
                    <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-stone-700">
                        <input type="checkbox" x-model="newTab" class="h-4 w-4 rounded border-stone-300 text-amber-500 focus:ring-amber-400">
                        Abrir en una pestaña nueva
                    </label>
                </div>
            </template>

            <template x-if="template === 'image'">
                <div class="space-y-4">
                    <div>
                        <label for="html-image-src" class="field-label">URL de la imagen (src)</label>
                        <input id="html-image-src" type="text" x-model="src" spellcheck="false" class="field-input font-mono text-sm">
                    </div>
                    <div>
                        <label for="html-image-alt" class="field-label">Texto alternativo (alt)</label>
                        <input id="html-image-alt" type="text" x-model="alt" class="field-input">
                    </div>
                </div>
            </template>

            <template x-if="template === 'button'">
                <div>
                    <label for="html-button-text" class="field-label">Texto del botón</label>
                    <input id="html-button-text" type="text" x-model="text" class="field-input">
                </div>
            </template>

            <template x-if="template === 'card'">
                <div class="space-y-4">
                    <div>
                        <label for="html-card-title" class="field-label">Título</label>
                        <input id="html-card-title" type="text" x-model="cardTitle" class="field-input">
                    </div>
                    <div>
                        <label for="html-card-text" class="field-label">Descripción</label>
                        <textarea id="html-card-text" rows="5" x-model="cardText" class="field-input resize-y"></textarea>
                    </div>
                </div>
            </template>

            <template x-if="template === 'list'">
                <div class="space-y-4">
                    <div>
                        <label for="html-list-items" class="field-label">Elementos (uno por línea)</label>
                        <textarea id="html-list-items" rows="6" x-model="items" class="field-input resize-y font-mono text-sm"></textarea>
                    </div>
                    <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-stone-700">
                        <input type="checkbox" x-model="ordered" class="h-4 w-4 rounded border-stone-300 text-amber-500 focus:ring-amber-400">
                        Lista ordenada (ol)
                    </label>
                </div>
            </template>

            <p x-show="error" x-cloak x-text="error" class="rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700"></p>
        </div>

        <div class="space-y-4">
            <div class="rounded-2xl border border-stone-200/80 bg-white p-4 shadow-sm">
                <p class="mb-3 text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Vista previa</p>
                <template x-if="error">
                    <div class="flex h-56 items-center justify-center rounded-xl border border-dashed border-stone-300 bg-stone-50 px-4 text-center text-sm text-stone-500">Completa los campos para ver la vista previa.</div>
                </template>
                <template x-if="! error">
                    <iframe title="Vista previa del HTML generado" sandbox="" x-bind:srcdoc="previewDocument" class="h-56 w-full rounded-xl border border-stone-200 bg-white"></iframe>
                </template>
            </div>

            <div class="rounded-2xl bg-stone-950 p-5 text-stone-100 shadow-lg">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Código HTML</p>
                    <div class="flex items-center gap-2">
                        <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-200 transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40" x-on:click="copy()" x-bind:disabled="! htmlCode || !! error" x-text="copied ? 'Copiado' : 'Copiar'"></button>
                        <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-200 transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40" x-on:click="download()" x-bind:disabled="! htmlCode || !! error">Descargar</button>
                    </div>
                </div>
                <pre class="mt-3 max-h-72 overflow-auto whitespace-pre-wrap break-words rounded-xl border border-white/10 bg-white/[0.03] p-4 font-mono text-xs leading-6 text-stone-200" x-text="htmlCode"></pre>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El código se genera y previsualiza en tu navegador sin ejecutar scripts.
    </p>
</div>
