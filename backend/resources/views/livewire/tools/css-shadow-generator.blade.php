<div x-data="cssShadowGenerator()" class="mx-auto max-w-5xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Generador de sombras CSS</h2>
        <p class="mt-1 text-sm text-stone-500">Diseña sombras de caja o de texto, con capas, color, opacidad y desplazamiento.</p>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="space-y-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="w-full sm:w-48">
                    <label for="shadow-mode" class="field-label">Tipo de sombra</label>
                    <select id="shadow-mode" x-model="mode" class="field-input">
                        <option value="box">Sombra de caja (box-shadow)</option>
                        <option value="text">Sombra de texto (text-shadow)</option>
                    </select>
                </div>
                <button type="button" class="rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="addLayer()">+ Añadir capa</button>
            </div>

            <div class="space-y-4">
                <template x-for="(layer, index) in layers" :key="layer.id">
                    <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400" x-text="'Capa ' + (index + 1)"></p>
                            <button type="button" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-stone-200 text-stone-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600 disabled:cursor-not-allowed disabled:opacity-35" x-on:click="removeLayer(index)" x-bind:disabled="layers.length <= 1" aria-label="Eliminar capa">
                                <x-ui.icon name="trash" class="h-4 w-4"/>
                            </button>
                        </div>

                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="field-label" x-bind:for="'shadow-x-' + layer.id">Desplazamiento X (px)</label>
                                <input type="number" step="1" x-bind:id="'shadow-x-' + layer.id" x-model.number="layer.x" class="field-input">
                            </div>
                            <div>
                                <label class="field-label" x-bind:for="'shadow-y-' + layer.id">Desplazamiento Y (px)</label>
                                <input type="number" step="1" x-bind:id="'shadow-y-' + layer.id" x-model.number="layer.y" class="field-input">
                            </div>
                            <div>
                                <label class="field-label" x-bind:for="'shadow-blur-' + layer.id">Difuminado (px)</label>
                                <input type="number" min="0" step="1" x-bind:id="'shadow-blur-' + layer.id" x-model.number="layer.blur" class="field-input">
                            </div>
                            <div x-show="mode === 'box'">
                                <label class="field-label" x-bind:for="'shadow-spread-' + layer.id">Expansión (px)</label>
                                <input type="number" step="1" x-bind:id="'shadow-spread-' + layer.id" x-model.number="layer.spread" class="field-input">
                            </div>
                            <div>
                                <label class="field-label" x-bind:for="'shadow-color-' + layer.id">Color</label>
                                <input type="color" x-bind:id="'shadow-color-' + layer.id" x-model="layer.color" class="h-[3.1rem] w-full cursor-pointer rounded-xl border border-stone-200 bg-white p-1.5 shadow-sm">
                            </div>
                            <div>
                                <label class="field-label" x-bind:for="'shadow-opacity-' + layer.id">Opacidad <span class="font-mono font-normal text-stone-500" x-text="Math.round(layer.opacity) + '%'"></span></label>
                                <input type="range" min="0" max="100" step="1" x-bind:id="'shadow-opacity-' + layer.id" x-model.number="layer.opacity" class="mt-2 w-full accent-amber-500">
                            </div>
                        </div>

                        <label x-show="mode === 'box'" class="mt-3 inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-stone-700">
                            <input type="checkbox" x-model="layer.inset" class="h-4 w-4 rounded border-stone-300 text-amber-500 focus:ring-amber-400">
                            Sombra interior (inset)
                        </label>
                    </div>
                </template>
            </div>
        </div>

        <div class="space-y-4">
            <div class="flex min-h-64 items-center justify-center rounded-3xl border border-stone-200/80 bg-stone-100 p-6 shadow-sm">
                <div class="flex h-32 w-48 items-center justify-center rounded-2xl bg-white text-center text-lg font-semibold text-stone-900" x-bind:style="previewStyle">
                    HerramientasYa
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
        La sombra se calcula en tu navegador y no se guarda.
    </p>
</div>
