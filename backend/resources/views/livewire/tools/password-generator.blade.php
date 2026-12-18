<div>
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Genera contraseñas seguras</h2>
        <p class="mt-1 text-sm text-stone-500">Contraseñas aleatorias generadas al instante. No se guardan ni se envían.</p>
    </div>

    @error('settings')
        <div class="mt-4 flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-100 text-xs font-bold">!</span>
            {{ $message }}
        </div>
    @enderror

    <div class="relative mt-5 overflow-hidden rounded-2xl bg-stone-950 p-5 text-white shadow-lg sm:p-6">
        <div class="pointer-events-none absolute -right-12 -top-14 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
        <div class="relative">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">Tu contraseña segura</p>
            <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-center">
                <code class="min-w-0 flex-1 break-all font-mono text-xl font-semibold tracking-wider text-white sm:text-2xl">{{ $password ?: '—' }}</code>
                <div x-data="{ copied: false }" class="flex shrink-0 items-center gap-2">
                    <button
                        type="button"
                        x-on:click="navigator.clipboard.writeText(@js($password)).then(() => { copied = true; setTimeout(() => copied = false, 1800) })"
                        x-bind:disabled="! @js($password)"
                        x-bind:class="copied ? 'border-emerald-400/40 bg-emerald-400/15 text-emerald-300' : 'border-white/15 bg-white/5 text-white hover:bg-white/10'"
                        class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-2.5 text-sm font-semibold transition disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        <x-ui.icon name="clipboard" class="h-4 w-4" x-show="! copied"/>
                        <x-ui.icon name="check-circle" class="h-4 w-4" x-show="copied" x-cloak/>
                        <span x-text="copied ? 'Copiado' : 'Copiar'">Copiar</span>
                    </button>
                    <button type="button" wire:click="generate" class="btn-accent px-4 py-2.5">
                        <x-ui.icon name="arrow-path" class="h-4 w-4"/> Generar
                    </button>
                </div>
            </div>

            <div class="mt-5 flex items-center gap-3">
                <div class="flex flex-1 gap-1.5">
                    @for ($i = 1; $i <= 4; $i++)
                        <span class="h-1.5 flex-1 rounded-full {{ $i <= $strength['score'] ? $strength['bar_class'] : 'bg-white/10' }}"></span>
                    @endfor
                </div>
                <span class="text-xs font-semibold text-stone-300">{{ $password ? $strength['label'] : 'Sin configurar' }}</span>
            </div>
            <p class="mt-2 text-[0.7rem] text-stone-400">
                @if ($password)
                    Longitud {{ $length }} · Entropía aproximada {{ $strength['entropy'] }} bits
                @else
                    Activa al menos un tipo de carácter para generar una contraseña.
                @endif
            </p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)]">
        <div>
            <div class="flex items-center justify-between gap-3">
                <label for="password-length" class="field-label mb-0">Longitud</label>
                <span class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">{{ $length }} caracteres</span>
            </div>
            <input id="password-length" type="range" min="8" max="64" step="1" wire:model.live="length" class="mt-3 w-full accent-amber-500">
            <div class="mt-1 flex justify-between text-[0.7rem] font-medium text-stone-400">
                <span>8</span>
                <span>64</span>
            </div>
            <p class="mt-3 text-xs leading-5 text-stone-500">Cuanto más larga, más difícil de descifrar. Recomendado: 16 o más.</p>
        </div>

        <div>
            <p class="field-label">Incluir</p>
            <div class="grid gap-2.5 sm:grid-cols-2">
                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-stone-200 bg-white px-3.5 py-3 text-sm font-medium text-stone-700 transition hover:border-amber-300 has-[:checked]:border-amber-300 has-[:checked]:bg-amber-50/60">
                    <input type="checkbox" wire:model.live="useUppercase" class="h-4 w-4 rounded border-stone-300 accent-amber-500">
                    Mayúsculas <span class="ml-auto text-xs text-stone-400">A-Z</span>
                </label>
                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-stone-200 bg-white px-3.5 py-3 text-sm font-medium text-stone-700 transition hover:border-amber-300 has-[:checked]:border-amber-300 has-[:checked]:bg-amber-50/60">
                    <input type="checkbox" wire:model.live="useLowercase" class="h-4 w-4 rounded border-stone-300 accent-amber-500">
                    Minúsculas <span class="ml-auto text-xs text-stone-400">a-z</span>
                </label>
                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-stone-200 bg-white px-3.5 py-3 text-sm font-medium text-stone-700 transition hover:border-amber-300 has-[:checked]:border-amber-300 has-[:checked]:bg-amber-50/60">
                    <input type="checkbox" wire:model.live="useNumbers" class="h-4 w-4 rounded border-stone-300 accent-amber-500">
                    Números <span class="ml-auto text-xs text-stone-400">0-9</span>
                </label>
                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-stone-200 bg-white px-3.5 py-3 text-sm font-medium text-stone-700 transition hover:border-amber-300 has-[:checked]:border-amber-300 has-[:checked]:bg-amber-50/60">
                    <input type="checkbox" wire:model.live="useSymbols" class="h-4 w-4 rounded border-stone-300 accent-amber-500">
                    Símbolos <span class="ml-auto text-xs text-stone-400">!@#$</span>
                </label>
            </div>
        </div>
    </div>

    <p class="mt-5 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        Generada aleatoriamente y enviada solo a esta página. No queda almacenada.
    </p>
</div>
