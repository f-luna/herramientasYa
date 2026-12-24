<div x-data="cssGradientGenerator()" class="mx-auto max-w-5xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Generador de gradientes CSS</h2>
        <p class="mt-1 text-sm text-stone-500">Crea degradados lineales, radiales y cónicos con vista previa y CSS listo para copiar.</p>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="space-y-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="gradient-type" class="field-label">Tipo</label>
                    <select id="gradient-type" x-model="type" class="field-input">
                        <option value="linear">Lineal</option>
                        <option value="radial">Radial</option>
                        <option value="conic">Cónico</option>
                    </select>
                </div>
                <div x-show="type !== 'radial'">
                    <label for="gradient-angle" class="field-label">Ángulo <span class="font-mono font-normal text-stone-500" x-text="Math.round(angle) + '°'"></span></label>
                    <input id="gradient-angle" type="range" min="0" max="360" step="1" x-model.number="angle" class="mt-2 w-full accent-amber-500">
                </div>
                <div x-show="type === 'radial'">
                    <label for="gradient-shape" class="field-label">Forma</label>
                    <select id="gradient-shape" x-model="shape" class="field-input">
                        <option value="circle">Círculo</option>
                        <option value="ellipse">Elipse</option>
                    </select>
                </div>
                <div x-show="type !== 'linear'">
                    <label for="gradient-position" class="field-label">Posición</label>
                    <select id="gradient-position" x-model="position" class="field-input">
                        <option value="center">Centro</option>
                        <option value="top">Arriba</option>
                        <option value="bottom">Abajo</option>
                        <option value="left">Izquierda</option>
                        <option value="right">Derecha</option>
                        <option value="top left">Arriba izquierda</option>
                        <option value="top right">Arriba derecha</option>
                        <option value="bottom left">Abajo izquierda</option>
                        <option value="bottom right">Abajo derecha</option>
                    </select>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400">Paradas de color</p>
                    <button type="button" class="rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="addStop()">+ Añadir parada</button>
                </div>
                <div class="mt-3 space-y-3">
                    <template x-for="(stop, index) in stops" :key="stop.id">
                        <div class="grid grid-cols-[3.25rem_minmax(0,1fr)_7rem_2.5rem] items-center gap-3">
                            <input type="color" x-model="stop.color" aria-label="Color de la parada" class="h-11 w-14 cursor-pointer rounded-xl border border-stone-200 bg-white p-1 shadow-sm">
                            <div>
                                <input type="range" min="0" max="100" step="1" x-model.number="stop.position" aria-label="Posición de la parada" class="w-full accent-amber-500">
                            </div>
                            <input type="number" min="0" max="100" step="1" x-model.number="stop.position" aria-label="Posición en porcentaje" class="field-input px-2 py-2 text-center font-mono text-sm">
                            <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-stone-200 text-stone-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600 disabled:cursor-not-allowed disabled:opacity-35" x-on:click="removeStop(index)" x-bind:disabled="stops.length <= 2" aria-label="Eliminar parada">
                                <x-ui.icon name="trash" class="h-4 w-4"/>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="rounded-3xl border border-stone-200/80 bg-white p-3 shadow-sm">
                <div class="h-56 rounded-2xl" x-bind:style="previewStyle"></div>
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
        El gradiente se genera en tu navegador y no se guarda.
    </p>
</div>
