<div x-data="studyFlashcards()" class="mx-auto max-w-4xl">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-stone-950">Generador de fichas de estudio</h2>
            <p class="mt-1 text-sm text-stone-500">Crea tarjetas de pregunta y respuesta y repásalas en modo estudio.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn-ghost" x-on:click="loadExample()"><x-ui.icon name="sparkles" class="h-4 w-4"/> Ejemplo</button>
            <button type="button" class="btn-ghost" x-on:click="clear()"><x-ui.icon name="trash" class="h-4 w-4"/> Limpiar</button>
        </div>
    </div>

    <div x-show="mode === 'edit'" class="mt-5">
        <div class="space-y-4">
            <template x-for="(card, index) in cards" :key="card.id">
                <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-400" x-text="'Ficha ' + (index + 1)"></p>
                        <button type="button" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-stone-200 text-stone-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600" x-on:click="removeCard(index)" aria-label="Eliminar ficha">
                            <x-ui.icon name="trash" class="h-4 w-4"></x-ui.icon>
                        </button>
                    </div>
                    <div class="mt-3 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="field-label" x-bind:for="'flashcard-question-' + card.id">Pregunta</label>
                            <textarea rows="3" x-bind:id="'flashcard-question-' + card.id" x-model="card.question" placeholder="¿Qué quieres recordar?" class="field-input resize-y"></textarea>
                        </div>
                        <div>
                            <label class="field-label" x-bind:for="'flashcard-answer-' + card.id">Respuesta</label>
                            <textarea rows="3" x-bind:id="'flashcard-answer-' + card.id" x-model="card.answer" placeholder="Escribe la respuesta..." class="field-input resize-y"></textarea>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-3">
            <button type="button" class="btn-ghost" x-on:click="addCard()"><x-ui.icon name="clipboard" class="h-4 w-4"/> Añadir ficha</button>
            <button type="button" class="btn-dark" x-on:click="startStudy()"><x-ui.icon name="eye" class="h-4 w-4"/> Modo estudio</button>
            <button type="button" class="btn-ghost" x-on:click="copyText()" x-bind:disabled="validCards.length === 0" x-text="copied ? 'Copiado' : 'Copiar texto'"></button>
            <button type="button" class="btn-ghost" x-on:click="download()" x-bind:disabled="validCards.length === 0">Descargar .txt</button>
        </div>

        <p x-show="error" x-cloak x-text="error" class="mt-4 rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700"></p>
    </div>

    <div x-show="mode === 'study'" x-cloak class="mt-5">
        <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-stone-950 via-stone-900 to-stone-800 p-6 text-white shadow-lg sm:p-8">
            <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl"></div>
            <div class="relative">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-amber-300" x-text="'Ficha ' + progressLabel"></span>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold text-stone-200 transition hover:bg-white/10" x-on:click="shuffleStudy()">Barajar</button>
                        <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold text-stone-200 transition hover:bg-white/10" x-on:click="exitStudy()">Volver a editar</button>
                    </div>
                </div>

                <template x-if="currentCard">
                    <div class="mt-8">
                        <p class="text-center text-2xl font-semibold tracking-tight text-white sm:text-3xl" x-text="currentCard.question"></p>

                        <div class="mt-6 flex justify-center">
                            <button type="button" class="btn-accent" x-on:click="toggleAnswer()" x-text="showAnswer ? 'Ocultar respuesta' : 'Mostrar respuesta'"></button>
                        </div>

                        <div x-show="showAnswer" x-cloak class="mx-auto mt-6 max-w-xl rounded-2xl border border-emerald-400/20 bg-emerald-400/10 px-5 py-4 text-center">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-300">Respuesta</p>
                            <p class="mt-2 text-lg leading-7 text-emerald-50" x-text="currentCard.answer"></p>
                        </div>

                        <div class="mt-8 flex items-center justify-center gap-3">
                            <button type="button" class="rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10" x-on:click="previousCard()">Anterior</button>
                            <button type="button" class="rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10" x-on:click="nextCard()">Siguiente</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <p class="mt-4 flex items-start gap-2 text-xs leading-5 text-stone-500">
        <x-ui.icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"/>
        Las fichas se crean en tu navegador y no se guardan en ningún servidor.
    </p>
</div>
