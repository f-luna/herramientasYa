<div x-data="colorPicker()" class="mx-auto max-w-4xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Selector de colores</h2>
        <p class="mt-1 text-sm text-stone-500">Elige un color y obtén sus valores HEX, RGB y HSL listos para copiar.</p>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="space-y-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-[8rem_minmax(0,1fr)] sm:items-end">
                <div>
                    <label for="color-native" class="field-label">Selector visual</label>
                    <input id="color-native" type="color" x-model="hex" x-on:input="hex = $event.target.value; fromHex()" class="h-[3.1rem] w-full cursor-pointer rounded-xl border border-stone-200 bg-white p-1.5 shadow-sm">
                </div>
                <div>
                    <label for="color-hex" class="field-label">HEX</label>
                    <input id="color-hex" type="text" x-model="hex" x-on:input="hex = $event.target.value; fromHex()" maxlength="7" spellcheck="false" class="field-input font-mono uppercase" autocomplete="off">
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">RGB</p>
                <div class="mt-3 space-y-3">
                    <div class="grid grid-cols-[4rem_minmax(0,1fr)_4rem] items-center gap-3">
                        <label for="color-r" class="text-sm font-medium text-stone-700">Rojo</label>
                        <input id="color-r" type="range" min="0" max="255" step="1" x-model.number="r" x-on:input="r = Number($event.target.value); fromRgb()" class="w-full accent-amber-500">
                        <input type="number" min="0" max="255" step="1" x-model.number="r" x-on:input="r = Number($event.target.value); fromRgb()" aria-label="Rojo" class="field-input px-2 py-2 text-center font-mono text-sm">
                    </div>
                    <div class="grid grid-cols-[4rem_minmax(0,1fr)_4rem] items-center gap-3">
                        <label for="color-g" class="text-sm font-medium text-stone-700">Verde</label>
                        <input id="color-g" type="range" min="0" max="255" step="1" x-model.number="g" x-on:input="g = Number($event.target.value); fromRgb()" class="w-full accent-amber-500">
                        <input type="number" min="0" max="255" step="1" x-model.number="g" x-on:input="g = Number($event.target.value); fromRgb()" aria-label="Verde" class="field-input px-2 py-2 text-center font-mono text-sm">
                    </div>
                    <div class="grid grid-cols-[4rem_minmax(0,1fr)_4rem] items-center gap-3">
                        <label for="color-b" class="text-sm font-medium text-stone-700">Azul</label>
                        <input id="color-b" type="range" min="0" max="255" step="1" x-model.number="b" x-on:input="b = Number($event.target.value); fromRgb()" class="w-full accent-amber-500">
                        <input type="number" min="0" max="255" step="1" x-model.number="b" x-on:input="b = Number($event.target.value); fromRgb()" aria-label="Azul" class="field-input px-2 py-2 text-center font-mono text-sm">
                    </div>
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">HSL</p>
                <div class="mt-3 space-y-3">
                    <div class="grid grid-cols-[4rem_minmax(0,1fr)_4rem] items-center gap-3">
                        <label for="color-h" class="text-sm font-medium text-stone-700">Tono</label>
                        <input id="color-h" type="range" min="0" max="360" step="1" x-model.number="h" x-on:input="h = Number($event.target.value); fromHsl()" class="w-full accent-amber-500">
                        <input type="number" min="0" max="360" step="1" x-model.number="h" x-on:input="h = Number($event.target.value); fromHsl()" class="field-input px-2 py-2 text-center font-mono text-sm">
                    </div>
                    <div class="grid grid-cols-[4rem_minmax(0,1fr)_4rem] items-center gap-3">
                        <label for="color-s" class="text-sm font-medium text-stone-700">Saturación</label>
                        <input id="color-s" type="range" min="0" max="100" step="1" x-model.number="s" x-on:input="s = Number($event.target.value); fromHsl()" class="w-full accent-amber-500">
                        <input type="number" min="0" max="100" step="1" x-model.number="s" x-on:input="s = Number($event.target.value); fromHsl()" class="field-input px-2 py-2 text-center font-mono text-sm">
                    </div>
                    <div class="grid grid-cols-[4rem_minmax(0,1fr)_4rem] items-center gap-3">
                        <label for="color-l" class="text-sm font-medium text-stone-700">Luminosidad</label>
                        <input id="color-l" type="range" min="0" max="100" step="1" x-model.number="l" x-on:input="l = Number($event.target.value); fromHsl()" class="w-full accent-amber-500">
                        <input type="number" min="0" max="100" step="1" x-model.number="l" x-on:input="l = Number($event.target.value); fromHsl()" class="field-input px-2 py-2 text-center font-mono text-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="rounded-3xl border border-stone-200/80 p-3 shadow-sm">
                <div class="h-52 rounded-2xl transition-colors duration-200" x-bind:style="previewStyle"></div>
            </div>

            <div class="space-y-3 rounded-2xl bg-stone-950 p-5 text-stone-100 shadow-lg">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">HEX</p>
                        <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-200 transition hover:bg-white/10" x-on:click="copy(safeHex)" x-text="copied === safeHex ? 'Copiado' : 'Copiar'"></button>
                    </div>
                    <p class="mt-1 font-mono text-sm text-white" x-text="safeHex"></p>
                </div>
                <div class="border-t border-white/10 pt-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">RGB</p>
                        <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-200 transition hover:bg-white/10" x-on:click="copy(rgbString)" x-text="copied === rgbString ? 'Copiado' : 'Copiar'"></button>
                    </div>
                    <p class="mt-1 font-mono text-sm text-white" x-text="rgbString"></p>
                </div>
                <div class="border-t border-white/10 pt-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">HSL</p>
                        <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-stone-200 transition hover:bg-white/10" x-on:click="copy(hslString)" x-text="copied === hslString ? 'Copiado' : 'Copiar'"></button>
                    </div>
                    <p class="mt-1 font-mono text-sm text-white" x-text="hslString"></p>
                </div>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        Las conversiones se realizan en tu navegador y no se guarda el color.
    </p>
</div>
