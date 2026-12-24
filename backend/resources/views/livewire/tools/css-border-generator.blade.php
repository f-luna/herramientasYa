<div x-data="cssBorderGenerator()" class="mx-auto max-w-5xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Generador de bordes CSS</h2>
        <p class="mt-1 text-sm text-stone-500">Ajusta border-radius en las cuatro esquinas y añade borde, estilo y color.</p>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="space-y-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Radio de esquinas</p>
                    <div class="w-28">
                        <label for="border-unit" class="sr-only">Unidad</label>
                        <select id="border-unit" x-model="unit" class="field-input px-3 py-2 text-sm">
                            <option value="px">px</option>
                            <option value="rem">rem</option>
                            <option value="%">%</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="border-tl" class="field-label">Superior izquierda <span class="font-mono font-normal text-stone-500" x-text="topLeft + unit"></span></label>
                        <input id="border-tl" type="range" min="0" max="100" step="1" x-model.number="topLeft" class="w-full accent-amber-500">
                    </div>
                    <div>
                        <label for="border-tr" class="field-label">Superior derecha <span class="font-mono font-normal text-stone-500" x-text="topRight + unit"></span></label>
                        <input id="border-tr" type="range" min="0" max="100" step="1" x-model.number="topRight" class="w-full accent-amber-500">
                    </div>
                    <div>
                        <label for="border-br" class="field-label">Inferior derecha <span class="font-mono font-normal text-stone-500" x-text="bottomRight + unit"></span></label>
                        <input id="border-br" type="range" min="0" max="100" step="1" x-model.number="bottomRight" class="w-full accent-amber-500">
                    </div>
                    <div>
                        <label for="border-bl" class="field-label">Inferior izquierda <span class="font-mono font-normal text-stone-500" x-text="bottomLeft + unit"></span></label>
                        <input id="border-bl" type="range" min="0" max="100" step="1" x-model.number="bottomLeft" class="w-full accent-amber-500">
                    </div>
                </div>
            </div>

            <div class="border-t border-stone-100 pt-5">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Borde</p>
                <div class="mt-3 grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="border-width" class="field-label">Grosor (px)</label>
                        <input id="border-width" type="number" min="0" max="100" step="1" x-model.number="borderWidth" class="field-input">
                    </div>
                    <div>
                        <label for="border-style" class="field-label">Estilo</label>
                        <select id="border-style" x-model="borderStyle" class="field-input">
                            <option value="solid">Sólido</option>
                            <option value="dashed">Discontinuo</option>
                            <option value="dotted">Punteado</option>
                            <option value="double">Doble</option>
                            <option value="none">Sin borde</option>
                        </select>
                    </div>
                    <div>
                        <label for="border-color" class="field-label">Color</label>
                        <input id="border-color" type="color" x-model="borderColor" class="h-[3.1rem] w-full cursor-pointer rounded-xl border border-stone-200 bg-white p-1.5 shadow-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="flex min-h-64 items-center justify-center rounded-3xl border border-stone-200/80 bg-stone-100 p-6 shadow-sm">
                <div class="flex h-36 w-52 items-center justify-center rounded-2xl bg-linear-to-br from-amber-300 to-orange-400 text-sm font-semibold text-stone-900" x-bind:style="previewStyle">
                    Vista previa
                </div>
            </div>

            <div class="rounded-2xl bg-stone-950 p-5 text-stone-100 shadow-lg">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">CSS</p>
                    <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-200 transition hover:bg-white/10" x-on:click="copy()" x-text="copied ? 'Copiado' : 'Copiar'"></button>
                </div>
                <pre class="mt-3 overflow-auto whitespace-pre-wrap break-words rounded-xl border border-white/10 bg-white/[0.03] p-3 font-mono text-xs leading-6 text-stone-200" x-text="cssRule"></pre>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El CSS se genera en tu navegador y no se guarda.
    </p>
</div>
