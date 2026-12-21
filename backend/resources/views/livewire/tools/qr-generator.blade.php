<div x-data="qrGenerator()">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Genera un código QR</h2>
        <p class="mt-1 text-sm text-stone-500">Convierte cualquier texto o enlace en un código QR descargable.</p>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="space-y-4">
            <div>
                <label for="qr-text" class="field-label">Texto o enlace</label>
                <textarea
                    id="qr-text"
                    rows="6"
                    x-model="text"
                    x-on:input.debounce.350ms="generate()"
                    maxlength="1000"
                    placeholder="https://herramientasya.online"
                    class="field-input min-h-[9rem] resize-y font-mono text-sm leading-6"
                ></textarea>
                <p class="mt-1 text-xs text-stone-500" x-text="text.length + ' / 1000 caracteres'"></p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="qr-size" class="field-label">Tamaño</label>
                    <select id="qr-size" x-model="size" x-on:change="generate()" class="field-input">
                        <option value="128">128 × 128 px</option>
                        <option value="256">256 × 256 px</option>
                        <option value="384">384 × 384 px</option>
                        <option value="512">512 × 512 px</option>
                        <option value="1024">1024 × 1024 px</option>
                    </select>
                </div>
                <div>
                    <label for="qr-level" class="field-label">Corrección de errores</label>
                    <select id="qr-level" x-model="level" x-on:change="generate()" class="field-input">
                        <option value="L">Baja (L)</option>
                        <option value="M">Media (M)</option>
                        <option value="Q">Alta (Q)</option>
                        <option value="H">Máxima (H)</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="button" class="btn-accent" x-on:click="generate()" x-bind:disabled="processing">
                    <x-ui.icon name="sparkles" class="h-4 w-4"/> Generar QR
                </button>
                <button type="button" class="rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:border-amber-300 hover:text-amber-700" x-on:click="clear()">Limpiar</button>
            </div>

            <p x-show="error" x-cloak x-text="error" class="rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700"></p>
        </div>

        <div class="relative flex flex-col items-center justify-center overflow-hidden rounded-2xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg">
            <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative flex w-full flex-col items-center">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Vista previa</p>
                <div class="mt-4 flex h-56 w-56 items-center justify-center rounded-2xl bg-white p-3 shadow-lg">
                    <template x-if="output">
                        <img :src="output" alt="Código QR generado" class="h-full w-full object-contain">
                    </template>
                    <template x-if="! output">
                        <div class="flex flex-col items-center gap-2 text-center text-stone-400">
                            <x-ui.icon name="photo" class="h-8 w-8"/>
                            <span class="text-xs font-medium" x-text="processing ? 'Generando...' : 'Escribe un texto o enlace'"></span>
                        </div>
                    </template>
                </div>
                <button
                    type="button"
                    x-show="output"
                    x-cloak
                    x-on:click="download()"
                    class="mt-5 rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-semibold text-stone-950 transition hover:bg-amber-300"
                >
                    Descargar PNG
                </button>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El código QR se genera en tu navegador y no se envía a ningún servidor.
    </p>
</div>
