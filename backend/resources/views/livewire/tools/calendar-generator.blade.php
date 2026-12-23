@php
    $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
@endphp

<div x-data="calendarGenerator()" class="mx-auto max-w-3xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Generador de calendarios</h2>
        <p class="mt-1 text-sm text-stone-500">Crea y consulta calendarios mensuales con la semana empezando en lunes o domingo.</p>
    </div>

    <div class="mt-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">
            <div>
                <label for="calendar-month" class="field-label">Mes</label>
                <select id="calendar-month" x-model.number="month" class="field-input">
                    @foreach ($months as $index => $month)
                        <option value="{{ $index }}">{{ $month }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="calendar-year" class="field-label">Año</label>
                <input id="calendar-year" type="number" min="1900" max="2200" step="1" x-model="year" x-on:change="normalizeYear()" class="field-input">
            </div>
            <div>
                <label for="calendar-start" class="field-label">Semana empieza en</label>
                <select id="calendar-start" x-model.number="weekStartsOn" class="field-input">
                    <option value="1">Lunes</option>
                    <option value="0">Domingo</option>
                </select>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" class="rounded-xl border border-stone-200 bg-white px-3 py-3 text-sm font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="previousMonth()" aria-label="Mes anterior">
                    <x-ui.icon name="arrow-left" class="h-4 w-4"/>
                </button>
                <button type="button" class="rounded-xl border border-stone-200 bg-white px-3 py-3 text-sm font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="goToday()">
                    Hoy
                </button>
                <button type="button" class="rounded-xl border border-stone-200 bg-white px-3 py-3 text-sm font-semibold text-stone-600 transition hover:border-amber-300 hover:text-amber-700" x-on:click="nextMonth()" aria-label="Mes siguiente">
                    <x-ui.icon name="arrow-right" class="h-4 w-4"/>
                </button>
            </div>
        </div>
    </div>

    <div class="mt-5 rounded-3xl border border-stone-200/80 bg-white p-5 shadow-xl shadow-stone-900/5 sm:p-8">
        <div class="flex items-center justify-between gap-3">
            <h3 class="text-2xl font-semibold tracking-tight text-stone-950" x-text="calendar.title">Calendario</h3>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-200/70">
                <x-ui.icon name="clock" class="h-3.5 w-3.5"/> Mensual
            </span>
        </div>

        <div class="mt-6 grid grid-cols-7 gap-1 text-center text-xs font-semibold uppercase tracking-wide text-stone-400">
            <template x-for="(label, index) in calendar.weekdays" :key="label + index">
                <div class="py-2" x-text="label"></div>
            </template>
        </div>

        <div class="mt-1 space-y-1">
            <template x-for="(week, weekIndex) in calendar.weeks" :key="weekIndex">
                <div class="grid grid-cols-7 gap-1">
                    <template x-for="(cell, cellIndex) in week" :key="weekIndex + '-' + cellIndex">
                        <div
                            class="flex aspect-square items-center justify-center rounded-xl text-sm transition"
                            x-bind:class="cell ? (cell.isToday ? 'bg-amber-400 font-semibold text-stone-950 shadow-sm' : 'text-stone-700 hover:bg-stone-100') : ''"
                        >
                            <span x-text="cell ? cell.day : ''"></span>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El calendario se genera en tu navegador y no se guarda.
    </p>
</div>
