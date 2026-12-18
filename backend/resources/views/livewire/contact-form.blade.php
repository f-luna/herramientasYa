<div class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-xl shadow-stone-900/5 sm:p-8">
    @if ($sent)
        <div class="py-6 text-center" wire:key="contact-success">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100">
                <x-ui.icon name="check-circle" class="h-8 w-8"/>
            </span>
            <h2 class="mt-5 text-2xl font-semibold tracking-tight text-stone-950">¡Mensaje enviado!</h2>
            <p class="mx-auto mt-3 max-w-sm text-sm leading-6 text-stone-600">
                Gracias por escribirnos. Revisaremos tu mensaje y lo tendremos en cuenta.
            </p>
            <button type="button" wire:click="sendAnother" class="btn-ghost mt-6">
                Enviar otro mensaje
            </button>
        </div>
    @else
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-600">Escríbenos</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-stone-950">Envíanos un mensaje</h2>
                <p class="mt-2 text-sm leading-6 text-stone-600">Completa el formulario y te responderemos lo antes posible.</p>
            </div>
            <span class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 sm:flex">
                <x-ui.icon name="envelope" class="h-6 w-6"/>
            </span>
        </div>

        <form wire:submit="submit" class="mt-6 space-y-5" novalidate>
            <div class="hidden" aria-hidden="true">
                <label for="contact-website">No completes este campo</label>
                <input id="contact-website" name="website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="contact-name" class="field-label">Nombre</label>
                    <input
                        id="contact-name"
                        type="text"
                        wire:model="name"
                        autocomplete="name"
                        placeholder="Tu nombre"
                        class="field-input @error('name') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                    >
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="contact-email" class="field-label">Correo electrónico</label>
                    <input
                        id="contact-email"
                        type="email"
                        wire:model="email"
                        autocomplete="email"
                        placeholder="tu@correo.com"
                        class="field-input @error('email') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="contact-subject" class="field-label">Asunto <span class="font-normal text-stone-400">(opcional)</span></label>
                <input
                    id="contact-subject"
                    type="text"
                    wire:model="subject"
                    placeholder="Sugerencia, error, colaboración..."
                    class="field-input @error('subject') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                >
                @error('subject')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between gap-3">
                    <label for="contact-message" class="field-label">Mensaje</label>
                    <span class="mb-2 text-xs text-stone-400">Máximo 3000 caracteres</span>
                </div>
                <textarea
                    id="contact-message"
                    rows="6"
                    wire:model="message"
                    maxlength="3000"
                    placeholder="Cuéntanos en qué podemos ayudarte..."
                    class="field-input resize-y @error('message') border-rose-300 focus:border-rose-400 focus:ring-rose-100 @enderror"
                ></textarea>
                @error('message')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-dark w-full" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2">
                    Enviar mensaje <x-ui.icon name="arrow-right" class="h-4 w-4"/>
                </span>
                <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
                    </svg>
                    Enviando...
                </span>
            </button>

            <p class="text-center text-xs leading-5 text-stone-500">
                Al enviar aceptas que guardemos tu mensaje para poder responderte.
            </p>
        </form>
    @endif
</div>
