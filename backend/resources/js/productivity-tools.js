import {
    buildCalendarMonth,
    calculateWorkShift,
    countdownParts,
    formatDecimalHours,
    formatHoursMinutes,
    formatLocalDateTimeValue,
    formatLongDate,
    formatLongDateTime,
    formatStopwatch,
    formatTimer,
    pad2,
    parseLocalDateTime,
    summarizeDateRange,
    summarizeDateShift,
    summarizeWorkShifts,
    todayIso,
} from './productivity-utils.js';

function beep() {
    if (typeof window === 'undefined') {
        return;
    }

    const AudioContextClass = window.AudioContext || window.webkitAudioContext;

    if (!AudioContextClass) {
        return;
    }

    try {
        const context = new AudioContextClass();
        const now = context.currentTime;

        [0, 0.25, 0.55].forEach((offset) => {
            const oscillator = context.createOscillator();
            const gain = context.createGain();

            oscillator.type = 'sine';
            oscillator.frequency.value = 880;
            gain.gain.setValueAtTime(0.0001, now + offset);
            gain.gain.exponentialRampToValueAtTime(0.18, now + offset + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + offset + 0.18);

            oscillator.connect(gain);
            gain.connect(context.destination);
            oscillator.start(now + offset);
            oscillator.stop(now + offset + 0.2);
        });

        window.setTimeout(() => {
            context.close().catch(() => {});
        }, 1200);
    } catch {
        // Audio is optional; the visual timer still works without it.
    }
}

export function stopwatch() {
    return {
        running: false,
        startedAt: 0,
        accumulatedMs: 0,
        elapsedMs: 0,
        laps: [],
        ticker: null,

        init() {
            this.ticker = window.setInterval(() => this.tick(), 33);
        },

        destroy() {
            window.clearInterval(this.ticker);
        },

        tick() {
            if (!this.running) {
                return;
            }

            this.elapsedMs = this.accumulatedMs + (Date.now() - this.startedAt);
        },

        currentElapsed() {
            return this.running
                ? this.accumulatedMs + (Date.now() - this.startedAt)
                : this.elapsedMs;
        },

        toggle() {
            if (this.running) {
                this.pause();

                return;
            }

            this.start();
        },

        start() {
            if (this.running) {
                return;
            }

            this.startedAt = Date.now();
            this.running = true;
            this.tick();
        },

        pause() {
            if (!this.running) {
                return;
            }

            const elapsed = this.currentElapsed();
            this.elapsedMs = elapsed;
            this.accumulatedMs = elapsed;
            this.running = false;
        },

        reset() {
            this.running = false;
            this.startedAt = 0;
            this.accumulatedMs = 0;
            this.elapsedMs = 0;
            this.laps = [];
        },

        lap() {
            if (!this.running && this.elapsedMs === 0) {
                return;
            }

            const total = this.currentElapsed();
            this.elapsedMs = total;

            if (this.running) {
                this.accumulatedMs = total;
                this.startedAt = Date.now();
            }

            const previousTotal = this.laps.length > 0
                ? this.laps[this.laps.length - 1].totalMs
                : 0;

            this.laps.push({
                number: this.laps.length + 1,
                totalMs: total,
                splitMs: total - previousTotal,
                totalLabel: formatStopwatch(total),
                splitLabel: formatStopwatch(total - previousTotal),
            });
        },

        get displayTime() {
            return formatStopwatch(this.elapsedMs);
        },

        get primaryLabel() {
            if (this.running) {
                return 'Pausar';
            }

            return this.elapsedMs > 0 ? 'Reanudar' : 'Iniciar';
        },
    };
}

export function timer() {
    const parseValue = (value, max) => {
        const number = Number.parseInt(value, 10);

        if (!Number.isFinite(number)) {
            return 0;
        }

        return Math.min(max, Math.max(0, number));
    };

    return {
        hours: 0,
        minutes: 5,
        seconds: 0,
        status: 'idle',
        durationMs: 0,
        remainingMs: 0,
        endAt: 0,
        error: '',
        ticker: null,

        init() {
            this.ticker = window.setInterval(() => this.tick(), 200);
        },

        destroy() {
            window.clearInterval(this.ticker);
        },

        get inputMs() {
            const hours = parseValue(this.hours, 99);
            const minutes = parseValue(this.minutes, 59);
            const seconds = parseValue(this.seconds, 59);

            return ((hours * 3600) + (minutes * 60) + seconds) * 1000;
        },

        get displayMs() {
            return this.status === 'idle' ? this.inputMs : this.remainingMs;
        },

        get displayRemaining() {
            return formatTimer(this.displayMs);
        },

        get primaryLabel() {
            if (this.status === 'running') {
                return 'Pausar';
            }

            if (this.status === 'paused') {
                return 'Reanudar';
            }

            if (this.status === 'finished') {
                return 'Iniciar de nuevo';
            }

            return 'Iniciar';
        },

        get statusLabel() {
            return {
                idle: 'Listo',
                running: 'En marcha',
                paused: 'Pausado',
                finished: '¡Tiempo cumplido!',
            }[this.status] ?? 'Listo';
        },

        clearError() {
            this.error = '';
        },

        handleInput() {
            this.error = '';

            if (this.status === 'finished') {
                this.reset();
            }
        },

        setPreset(totalMinutes) {
            const minutes = Math.max(1, Number(totalMinutes) || 1);
            this.hours = Math.floor(minutes / 60);
            this.minutes = minutes % 60;
            this.seconds = 0;
            this.reset();
        },

        start() {
            if (this.status === 'running') {
                return;
            }

            if (this.status === 'paused') {
                this.endAt = Date.now() + this.remainingMs;
                this.status = 'running';

                return;
            }

            const total = this.inputMs;

            if (total <= 0) {
                this.error = 'Define un tiempo mayor que cero.';

                return;
            }

            this.error = '';
            this.durationMs = total;
            this.remainingMs = total;
            this.endAt = Date.now() + total;
            this.status = 'running';
        },

        pause() {
            if (this.status !== 'running') {
                return;
            }

            const left = Math.max(0, this.endAt - Date.now());

            if (left <= 0) {
                this.finish();

                return;
            }

            this.remainingMs = left;
            this.status = 'paused';
        },

        finish() {
            this.remainingMs = 0;
            this.status = 'finished';
            beep();
        },

        toggle() {
            if (this.status === 'running') {
                this.pause();

                return;
            }

            if (this.status === 'finished') {
                this.reset();
            }

            this.start();
        },

        reset() {
            this.status = 'idle';
            this.durationMs = 0;
            this.remainingMs = 0;
            this.endAt = 0;
            this.error = '';
        },

        tick() {
            if (this.status !== 'running') {
                return;
            }

            const left = this.endAt - Date.now();

            if (left <= 0) {
                this.finish();

                return;
            }

            this.remainingMs = left;
        },
    };
}

export function pomodoroTimer() {
    const parseRange = (value, fallback, min, max) => {
        const number = Number.parseInt(value, 10);

        if (!Number.isFinite(number)) {
            return fallback;
        }

        return Math.min(max, Math.max(min, number));
    };

    return {
        phase: 'work',
        status: 'ready',
        workMinutes: 25,
        shortMinutes: 5,
        longMinutes: 15,
        longEvery: 4,
        sessionsCompleted: 0,
        durationMs: 0,
        remainingMs: 0,
        endAt: 0,
        notice: '',
        error: '',
        ticker: null,

        init() {
            this.remainingMs = this.phaseDurationMs;
            this.ticker = window.setInterval(() => this.tick(), 200);
        },

        destroy() {
            window.clearInterval(this.ticker);
        },

        get phaseMinutes() {
            const raw = this.phase === 'work'
                ? this.workMinutes
                : this.phase === 'short'
                    ? this.shortMinutes
                    : this.longMinutes;

            return parseRange(raw, 25, 1, 180);
        },

        get phaseDurationMs() {
            return this.phaseMinutes * 60 * 1000;
        },

        get longEveryValue() {
            return parseRange(this.longEvery, 4, 1, 12);
        },

        get phaseLabel() {
            return {
                work: 'Trabajo',
                short: 'Descanso corto',
                long: 'Descanso largo',
            }[this.phase] ?? 'Trabajo';
        },

        get phaseHint() {
            return {
                work: 'Concentración sin interrupciones',
                short: 'Levántate y estira la vista',
                long: 'Pausa larga para recargar',
            }[this.phase] ?? '';
        },

        get displayMs() {
            return this.status === 'ready' ? this.phaseDurationMs : this.remainingMs;
        },

        get displayRemaining() {
            return formatTimer(this.displayMs);
        },

        get primaryLabel() {
            if (this.status === 'running') {
                return 'Pausar';
            }

            return this.status === 'paused' ? 'Reanudar' : 'Iniciar';
        },

        get progress() {
            const duration = this.status === 'ready' ? this.phaseDurationMs : this.durationMs;

            if (!duration || duration <= 0) {
                return 0;
            }

            const elapsed = duration - this.displayMs;
            const percentage = (elapsed / duration) * 100;

            return Math.min(100, Math.max(0, percentage));
        },

        get sessionsUntilLong() {
            const every = this.longEveryValue;
            const remainder = this.sessionsCompleted % every;

            return remainder === 0 ? every : every - remainder;
        },

        validateConfig() {
            const checks = [
                [this.workMinutes, 1, 180],
                [this.shortMinutes, 1, 60],
                [this.longMinutes, 1, 180],
                [this.longEvery, 1, 12],
            ];

            const valid = checks.every(([value, min, max]) => {
                const number = Number(value);

                return Number.isInteger(number) && number >= min && number <= max;
            });

            return valid
                ? null
                : 'Revisa la configuración: trabajo y descanso largo de 1 a 180 min, descanso corto de 1 a 60 min y sesiones de 1 a 12.';
        },

        syncDuration() {
            this.error = '';

            if (this.status === 'ready') {
                this.remainingMs = this.phaseDurationMs;
            }
        },

        start() {
            if (this.status === 'running') {
                return;
            }

            if (this.status === 'paused') {
                this.endAt = Date.now() + this.remainingMs;
                this.status = 'running';

                return;
            }

            const configError = this.validateConfig();

            if (configError) {
                this.error = configError;

                return;
            }

            this.error = '';
            this.notice = '';
            this.durationMs = this.phaseDurationMs;
            this.remainingMs = this.durationMs;
            this.endAt = Date.now() + this.remainingMs;
            this.status = 'running';
        },

        pause() {
            if (this.status !== 'running') {
                return;
            }

            const left = Math.max(0, this.endAt - Date.now());

            if (left <= 0) {
                this.finishPhase();

                return;
            }

            this.remainingMs = left;
            this.status = 'paused';
        },

        toggle() {
            if (this.status === 'running') {
                this.pause();

                return;
            }

            this.start();
        },

        finishPhase() {
            beep();

            if (this.phase === 'work') {
                this.sessionsCompleted++;

                this.phase = this.sessionsCompleted % this.longEveryValue === 0
                    ? 'long'
                    : 'short';
            } else {
                this.phase = 'work';
            }

            this.status = 'ready';
            this.endAt = 0;
            this.remainingMs = this.phaseDurationMs;
            this.durationMs = 0;
            this.notice = `Fase completada. Siguiente: ${this.phaseLabel}.`;
        },

        skip() {
            this.phase = this.phase === 'work' ? 'short' : 'work';
            this.status = 'ready';
            this.endAt = 0;
            this.remainingMs = this.phaseDurationMs;
            this.durationMs = 0;
            this.error = '';
            this.notice = `Fase omitida. Siguiente: ${this.phaseLabel}.`;
        },

        reset() {
            this.phase = 'work';
            this.status = 'ready';
            this.sessionsCompleted = 0;
            this.durationMs = 0;
            this.endAt = 0;
            this.notice = '';
            this.error = '';
            this.remainingMs = this.phaseDurationMs;
        },

        tick() {
            if (this.status !== 'running') {
                return;
            }

            const left = this.endAt - Date.now();

            if (left <= 0) {
                this.finishPhase();

                return;
            }

            this.remainingMs = left;
        },
    };
}

export function dateCalculator() {
    return {
        start: '',
        end: '',
        includeEnd: false,

        init() {
            const today = todayIso();
            this.start = today;
            this.end = today;
        },

        get startLabel() {
            return formatLongDate(this.start);
        },

        get endLabel() {
            return formatLongDate(this.end);
        },

        get result() {
            return summarizeDateRange(this.start, this.end, {
                includeEnd: this.includeEnd,
            });
        },

        swap() {
            [this.start, this.end] = [this.end, this.start];
        },

        useToday() {
            const today = todayIso();
            this.start = today;
            this.end = today;
        },
    };
}

function createDateShift(operation) {
    return {
        date: '',
        days: '7',

        init() {
            this.date = todayIso();
        },

        get inputLabel() {
            return formatLongDate(this.date);
        },

        get result() {
            return summarizeDateShift(this.date, this.days, operation);
        },

        setDays(value) {
            this.days = String(value);
        },

        useToday() {
            this.date = todayIso();
        },
    };
}

export function addDaysToDate() {
    return createDateShift('add');
}

export function subtractDaysFromDate() {
    return createDateShift('subtract');
}

export function calendarGenerator() {
    const now = new Date();

    return {
        year: now.getFullYear(),
        month: now.getMonth(),
        weekStartsOn: 1,
        today: todayIso(now),

        get parsedYear() {
            const number = Number.parseInt(this.year, 10);

            if (!Number.isFinite(number)) {
                return new Date().getFullYear();
            }

            return Math.min(2200, Math.max(1900, number));
        },

        get parsedMonth() {
            const number = Number.parseInt(this.month, 10);

            if (!Number.isFinite(number)) {
                return new Date().getMonth();
            }

            return Math.min(11, Math.max(0, number));
        },

        get calendar() {
            return buildCalendarMonth(this.parsedYear, this.parsedMonth, {
                weekStartsOn: Number(this.weekStartsOn),
                today: this.today,
            });
        },

        normalizeYear() {
            this.year = this.parsedYear;
        },

        previousMonth() {
            let month = this.parsedMonth - 1;
            let year = this.parsedYear;

            if (month < 0) {
                month = 11;
                year--;
            }

            if (year < 1900) {
                return;
            }

            this.year = year;
            this.month = month;
        },

        nextMonth() {
            let month = this.parsedMonth + 1;
            let year = this.parsedYear;

            if (month > 11) {
                month = 0;
                year++;
            }

            if (year > 2200) {
                return;
            }

            this.year = year;
            this.month = month;
        },

        goToday() {
            const current = new Date();
            this.today = todayIso(current);
            this.year = current.getFullYear();
            this.month = current.getMonth();
        },
    };
}

export function countdown() {
    return {
        eventName: '',
        target: '',
        nowMs: Date.now(),
        notified: false,
        wasCounting: false,
        ticker: null,

        init() {
            this.ticker = window.setInterval(() => this.tick(), 250);
        },

        destroy() {
            window.clearInterval(this.ticker);
        },

        get targetMs() {
            return parseLocalDateTime(this.target);
        },

        get targetDateLabel() {
            return this.targetMs === null ? '' : formatLongDateTime(this.targetMs);
        },

        get parts() {
            if (this.targetMs === null) {
                return null;
            }

            return countdownParts(this.targetMs, this.nowMs);
        },

        get displayDays() {
            return this.parts ? String(this.parts.days).padStart(2, '0') : '--';
        },

        get displayHours() {
            return this.parts ? pad2(this.parts.hours) : '--';
        },

        get displayMinutes() {
            return this.parts ? pad2(this.parts.minutes) : '--';
        },

        get displaySeconds() {
            return this.parts ? pad2(this.parts.seconds) : '--';
        },

        get statusLabel() {
            if (!this.target) {
                return 'Elige una fecha y hora';
            }

            if (this.targetMs === null) {
                return 'Fecha no válida';
            }

            return this.parts?.expired ? '¡Llegó el momento!' : 'Tiempo restante';
        },

        onTargetChange() {
            this.notified = false;
            this.wasCounting = false;
            this.nowMs = Date.now();
        },

        setPreset(hours) {
            const date = new Date(Date.now() + (hours * 3600 * 1000));
            this.target = formatLocalDateTimeValue(date);
            this.onTargetChange();
        },

        clear() {
            this.eventName = '';
            this.target = '';
            this.notified = false;
            this.wasCounting = false;
            this.nowMs = Date.now();
        },

        tick() {
            this.nowMs = Date.now();

            const parts = this.parts;

            if (!parts) {
                return;
            }

            if (!parts.expired) {
                this.wasCounting = true;
                this.notified = false;

                return;
            }

            if (this.wasCounting && !this.notified) {
                this.notified = true;
                beep();
            }
        },
    };
}

export function workHoursCalculator() {
    let nextId = 1;
    const createRow = () => ({
        id: nextId++,
        date: '',
        start: '09:00',
        end: '17:00',
        breakMinutes: '60',
    });

    return {
        rows: [createRow()],

        addRow() {
            this.rows.push(createRow());
        },

        removeRow(index) {
            if (this.rows.length <= 1) {
                return;
            }

            this.rows.splice(index, 1);
        },

        resetAll() {
            this.rows = [createRow()];
        },

        rowSummary(row) {
            return calculateWorkShift(row.start, row.end, row.breakMinutes);
        },

        rowResultText(row) {
            const result = this.rowSummary(row);

            if (!result.valid) {
                return result.error;
            }

            const overnight = result.overnight ? ' · cruza medianoche' : '';

            return `${formatHoursMinutes(result.workedMinutes)}${overnight}`;
        },

        get summary() {
            return summarizeWorkShifts(this.rows);
        },

        get totalWorkedLabel() {
            return formatHoursMinutes(this.summary.totalWorkedMinutes);
        },

        get totalWorkedDecimal() {
            return formatDecimalHours(this.summary.totalWorkedMinutes);
        },

        get totalBreakLabel() {
            return formatHoursMinutes(this.summary.totalBreakMinutes);
        },

        get totalGrossLabel() {
            return formatHoursMinutes(this.summary.totalGrossMinutes);
        },
    };
}
