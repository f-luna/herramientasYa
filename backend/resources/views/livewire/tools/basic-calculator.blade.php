<div x-data="basicCalculator()" x-on:keydown.window="handleKey($event)" class="mx-auto max-w-md">
    <div class="mb-5">
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Calculadora básica</h2>
        <p class="mt-1 text-sm text-stone-500">Suma, resta, multiplica, divide y calcula porcentajes al instante.</p>
    </div>

    <div class="rounded-3xl border border-stone-200/80 bg-stone-100/80 p-3 shadow-inner sm:p-4">
        <div class="relative overflow-hidden rounded-2xl bg-stone-950 px-5 py-5 text-white shadow-lg">
            <div class="pointer-events-none absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative flex min-h-[5.5rem] flex-col items-end justify-end text-right" aria-live="polite">
                <p class="w-full break-all text-2xl font-semibold tracking-tight sm:text-3xl" x-text="displayExpression"></p>
                <p class="mt-1 w-full break-all text-sm font-medium text-rose-300" x-show="error" x-cloak x-text="error"></p>
                <p class="mt-1 w-full break-all text-xl font-semibold text-amber-300" x-show="! error && justEvaluated" x-cloak x-text="'= ' + displayResult"></p>
                <p class="mt-1 w-full break-all text-sm text-stone-400" x-show="! error && ! justEvaluated && preview !== ''" x-cloak x-text="'= ' + displayPreview"></p>
            </div>
        </div>

        <div class="mt-3 grid grid-cols-4 gap-2 sm:gap-2.5">
            <button type="button" x-on:click="clear()" class="calc-key calc-key-danger" aria-label="Borrar todo">AC</button>
            <button type="button" x-on:click="backspace()" class="calc-key calc-key-function" aria-label="Borrar último carácter">⌫</button>
            <button type="button" x-on:click="postfix('%')" class="calc-key calc-key-function" aria-label="Porcentaje">%</button>
            <button type="button" x-on:click="operator('/')" class="calc-key calc-key-operator" aria-label="Dividir">÷</button>

            <button type="button" x-on:click="digit('7')" class="calc-key">7</button>
            <button type="button" x-on:click="digit('8')" class="calc-key">8</button>
            <button type="button" x-on:click="digit('9')" class="calc-key">9</button>
            <button type="button" x-on:click="operator('*')" class="calc-key calc-key-operator" aria-label="Multiplicar">×</button>

            <button type="button" x-on:click="digit('4')" class="calc-key">4</button>
            <button type="button" x-on:click="digit('5')" class="calc-key">5</button>
            <button type="button" x-on:click="digit('6')" class="calc-key">6</button>
            <button type="button" x-on:click="operator('-')" class="calc-key calc-key-operator" aria-label="Restar">−</button>

            <button type="button" x-on:click="digit('1')" class="calc-key">1</button>
            <button type="button" x-on:click="digit('2')" class="calc-key">2</button>
            <button type="button" x-on:click="digit('3')" class="calc-key">3</button>
            <button type="button" x-on:click="operator('+')" class="calc-key calc-key-operator" aria-label="Sumar">+</button>

            <button type="button" x-on:click="toggleSign()" class="calc-key calc-key-function" aria-label="Cambiar signo">±</button>
            <button type="button" x-on:click="digit('0')" class="calc-key">0</button>
            <button type="button" x-on:click="decimal()" class="calc-key" aria-label="Punto decimal">.</button>
            <button type="button" x-on:click="equals()" class="calc-key calc-key-equals" aria-label="Igual">=</button>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-500">
        <span class="inline-flex items-center gap-1.5">
            <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
            Cálculo instantáneo en tu navegador.
        </span>
        <span class="hidden sm:inline">Teclado: números, + − * /, Enter y Backspace</span>
    </div>
</div>
