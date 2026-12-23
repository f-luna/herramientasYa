export const MONTH_NAMES = [
    'enero',
    'febrero',
    'marzo',
    'abril',
    'mayo',
    'junio',
    'julio',
    'agosto',
    'septiembre',
    'octubre',
    'noviembre',
    'diciembre',
];

export const WEEKDAY_NAMES = [
    'domingo',
    'lunes',
    'martes',
    'miércoles',
    'jueves',
    'viernes',
    'sábado',
];

const WEEKDAY_SHORT_NAMES = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
const MS_PER_DAY = 86400000;

export function pad2(value) {
    return String(value).padStart(2, '0');
}

export function formatStopwatch(ms) {
    const safe = Number.isFinite(ms) ? Math.max(0, ms) : 0;
    const totalCentiseconds = Math.floor(safe / 10);
    const centiseconds = totalCentiseconds % 100;
    const totalSeconds = Math.floor(totalCentiseconds / 100);
    const seconds = totalSeconds % 60;
    const totalMinutes = Math.floor(totalSeconds / 60);
    const minutes = totalMinutes % 60;
    const hours = Math.floor(totalMinutes / 60);

    return `${pad2(hours)}:${pad2(minutes)}:${pad2(seconds)},${pad2(centiseconds)}`;
}

export function formatTimer(ms) {
    const safe = Number.isFinite(ms) ? Math.max(0, ms) : 0;
    const totalSeconds = Math.ceil(safe / 1000);
    const seconds = totalSeconds % 60;
    const totalMinutes = Math.floor(totalSeconds / 60);
    const minutes = totalMinutes % 60;
    const hours = Math.floor(totalMinutes / 60);

    if (hours > 0) {
        return `${pad2(hours)}:${pad2(minutes)}:${pad2(seconds)}`;
    }

    return `${pad2(minutes)}:${pad2(seconds)}`;
}

export function parseIsoDate(value) {
    const match = String(value ?? '').match(/^(\d{4})-(\d{2})-(\d{2})$/);

    if (!match) {
        return null;
    }

    const year = Number(match[1]);
    const month = Number(match[2]);
    const day = Number(match[3]);
    const date = new Date(Date.UTC(year, month - 1, day));

    if (
        date.getUTCFullYear() !== year ||
        date.getUTCMonth() !== month - 1 ||
        date.getUTCDate() !== day
    ) {
        return null;
    }

    return date;
}

export function toIsoDate(date) {
    if (!(date instanceof Date) || Number.isNaN(date.getTime())) {
        return null;
    }

    return `${date.getUTCFullYear()}-${pad2(date.getUTCMonth() + 1)}-${pad2(date.getUTCDate())}`;
}

export function todayIso(date = new Date()) {
    if (!(date instanceof Date) || Number.isNaN(date.getTime())) {
        return '';
    }

    return `${date.getFullYear()}-${pad2(date.getMonth() + 1)}-${pad2(date.getDate())}`;
}

export function addDays(isoDate, days) {
    const date = parseIsoDate(isoDate);

    if (!date || !Number.isFinite(Number(days))) {
        return null;
    }

    const result = new Date(date.getTime());
    result.setUTCDate(result.getUTCDate() + Math.trunc(Number(days)));

    return toIsoDate(result);
}

export function daysBetween(startIso, endIso) {
    const start = parseIsoDate(startIso);
    const end = parseIsoDate(endIso);

    if (!start || !end) {
        return null;
    }

    return Math.round((end.getTime() - start.getTime()) / MS_PER_DAY);
}

export function formatLongDate(isoDate) {
    const date = parseIsoDate(isoDate);

    if (!date) {
        return '';
    }

    const weekday = WEEKDAY_NAMES[date.getUTCDay()];
    const text = `${weekday}, ${date.getUTCDate()} de ${MONTH_NAMES[date.getUTCMonth()]} de ${date.getUTCFullYear()}`;

    return text.charAt(0).toUpperCase() + text.slice(1);
}

export function formatShortDate(isoDate) {
    const date = parseIsoDate(isoDate);

    if (!date) {
        return '';
    }

    return `${pad2(date.getUTCDate())}/${pad2(date.getUTCMonth() + 1)}/${date.getUTCFullYear()}`;
}

export function summarizeDateRange(startIso, endIso, { includeEnd = false } = {}) {
    if (!startIso || !endIso) {
        return { ready: false, error: null };
    }

    const diff = daysBetween(startIso, endIso);

    if (diff === null) {
        return { ready: false, error: 'Introduce dos fechas válidas.' };
    }

    const count = Math.abs(diff) + (includeEnd ? 1 : 0);
    const same = diff === 0;

    let description = 'La fecha final es posterior a la fecha inicial.';

    if (same) {
        description = 'Las dos fechas son el mismo día.';
    } else if (diff < 0) {
        description = 'La fecha final es anterior a la fecha inicial.';
    }

    return {
        ready: true,
        error: null,
        diff,
        count,
        weeks: Math.floor(count / 7),
        days: count % 7,
        reverse: diff < 0,
        same,
        description,
    };
}

export function summarizeDateShift(dateIso, daysValue, operation = 'add') {
    if (!dateIso || String(daysValue ?? '').trim() === '') {
        return { ready: false, error: null };
    }

    const trimmed = String(daysValue).trim();

    if (!/^\d+$/.test(trimmed)) {
        return { ready: false, error: 'Introduce un número entero de días.' };
    }

    const days = Number(trimmed);

    if (!Number.isSafeInteger(days) || days > 1000000) {
        return { ready: false, error: 'El máximo es 1.000.000 de días.' };
    }

    const delta = operation === 'subtract' ? -days : days;
    const iso = addDays(dateIso, delta);

    if (!iso) {
        return { ready: false, error: 'Introduce una fecha válida.' };
    }

    const sign = operation === 'subtract' ? '−' : '+';
    const unit = days === 1 ? 'día' : 'días';

    return {
        ready: true,
        error: null,
        days,
        iso,
        longDate: formatLongDate(iso),
        inputLongDate: formatLongDate(dateIso),
        inputShort: formatShortDate(dateIso),
        outputShort: formatShortDate(iso),
        description: `${formatShortDate(dateIso)} ${sign} ${days} ${unit} = ${formatShortDate(iso)}`,
    };
}

export function weekdayLabels(weekStartsOn = 1) {
    const start = Number(weekStartsOn) === 0 ? 0 : 1;

    return Array.from({ length: 7 }, (_, index) => WEEKDAY_SHORT_NAMES[(start + index) % 7]);
}

export function monthLabel(year, monthIndex) {
    const y = Number(year);
    const m = Number(monthIndex);

    if (!Number.isInteger(y) || !Number.isInteger(m) || m < 0 || m > 11) {
        return '';
    }

    const monthName = MONTH_NAMES[m];

    return `${monthName.charAt(0).toUpperCase()}${monthName.slice(1)} ${y}`;
}

export function buildCalendarMonth(year, monthIndex, { weekStartsOn = 1, today = null } = {}) {
    const y = Number(year);
    const m = Number(monthIndex);

    if (!Number.isInteger(y) || y < 1 || y > 9999 || !Number.isInteger(m) || m < 0 || m > 11) {
        return null;
    }

    const start = Number(weekStartsOn) === 0 ? 0 : 1;
    const firstWeekday = new Date(Date.UTC(y, m, 1)).getUTCDay();
    const offset = (firstWeekday - start + 7) % 7;
    const daysInMonth = new Date(Date.UTC(y, m + 1, 0)).getUTCDate();
    const cells = Array.from({ length: offset }, () => null);

    for (let day = 1; day <= daysInMonth; day++) {
        const iso = toIsoDate(new Date(Date.UTC(y, m, day)));
        cells.push({ day, iso, isToday: today === iso });
    }

    while (cells.length % 7 !== 0) {
        cells.push(null);
    }

    const weeks = [];

    for (let index = 0; index < cells.length; index += 7) {
        weeks.push(cells.slice(index, index + 7));
    }

    return {
        year: y,
        month: m,
        title: monthLabel(y, m),
        weekdays: weekdayLabels(start),
        weeks,
    };
}

export function countdownParts(targetMs, nowMs = Date.now()) {
    if (!Number.isFinite(targetMs) || !Number.isFinite(nowMs)) {
        return null;
    }

    const remaining = targetMs - nowMs;

    if (remaining <= 0) {
        return {
            expired: true,
            totalMs: 0,
            days: 0,
            hours: 0,
            minutes: 0,
            seconds: 0,
        };
    }

    const totalSeconds = Math.ceil(remaining / 1000);

    return {
        expired: false,
        totalMs: remaining,
        days: Math.floor(totalSeconds / 86400),
        hours: Math.floor((totalSeconds % 86400) / 3600),
        minutes: Math.floor((totalSeconds % 3600) / 60),
        seconds: totalSeconds % 60,
    };
}

export function formatLocalDateTimeValue(date) {
    if (!(date instanceof Date) || Number.isNaN(date.getTime())) {
        return '';
    }

    return `${date.getFullYear()}-${pad2(date.getMonth() + 1)}-${pad2(date.getDate())}T${pad2(date.getHours())}:${pad2(date.getMinutes())}`;
}

export function parseLocalDateTime(value) {
    const match = String(value ?? '').match(
        /^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})(?::(\d{2}))?$/,
    );

    if (!match) {
        return null;
    }

    const year = Number(match[1]);
    const month = Number(match[2]);
    const day = Number(match[3]);
    const hours = Number(match[4]);
    const minutes = Number(match[5]);
    const seconds = match[6] === undefined ? 0 : Number(match[6]);
    const date = new Date(year, month - 1, day, hours, minutes, seconds, 0);

    if (
        Number.isNaN(date.getTime()) ||
        date.getFullYear() !== year ||
        date.getMonth() !== month - 1 ||
        date.getDate() !== day ||
        date.getHours() !== hours ||
        date.getMinutes() !== minutes ||
        date.getSeconds() !== seconds
    ) {
        return null;
    }

    return date.getTime();
}

export function formatLongDateTime(ms) {
    if (!Number.isFinite(ms)) {
        return '';
    }

    const date = new Date(ms);
    const weekday = WEEKDAY_NAMES[date.getDay()];
    const text = `${weekday}, ${date.getDate()} de ${MONTH_NAMES[date.getMonth()]} de ${date.getFullYear()} a las ${pad2(date.getHours())}:${pad2(date.getMinutes())}`;

    return text.charAt(0).toUpperCase() + text.slice(1);
}

export function parseTimeToMinutes(value) {
    const match = String(value ?? '').trim().match(/^(\d{1,2}):(\d{2})$/);

    if (!match) {
        return null;
    }

    const hours = Number(match[1]);
    const minutes = Number(match[2]);

    if (hours > 23 || minutes > 59) {
        return null;
    }

    return (hours * 60) + minutes;
}

function invalidShift(error) {
    return {
        valid: false,
        error,
        grossMinutes: 0,
        breakMinutes: 0,
        workedMinutes: 0,
        overnight: false,
    };
}

export function calculateWorkShift(start, end, breakMinutes = 0) {
    const startMinutes = parseTimeToMinutes(start);
    const endMinutes = parseTimeToMinutes(end);

    if (startMinutes === null || endMinutes === null) {
        return invalidShift('Introduce horas válidas.');
    }

    let breakTotal = 0;
    const rawBreak = String(breakMinutes ?? '').trim();

    if (rawBreak !== '') {
        if (!/^\d+$/.test(rawBreak)) {
            return invalidShift('El descanso debe ser un número entero de minutos.');
        }

        breakTotal = Number(rawBreak);

        if (breakTotal > 1440) {
            return invalidShift('El descanso no puede superar 1440 minutos.');
        }
    }

    if (startMinutes === endMinutes) {
        return invalidShift('La hora de inicio y fin no pueden ser iguales.');
    }

    const overnight = endMinutes < startMinutes;
    const grossMinutes = overnight
        ? endMinutes + 1440 - startMinutes
        : endMinutes - startMinutes;

    if (breakTotal > grossMinutes) {
        return invalidShift('El descanso no puede superar la duración de la jornada.');
    }

    return {
        valid: true,
        error: null,
        grossMinutes,
        breakMinutes: breakTotal,
        workedMinutes: grossMinutes - breakTotal,
        overnight,
    };
}

export function summarizeWorkShifts(rows = []) {
    let totalGrossMinutes = 0;
    let totalBreakMinutes = 0;
    let totalWorkedMinutes = 0;
    let validRows = 0;
    const errors = [];

    (rows || []).forEach((row, index) => {
        const result = calculateWorkShift(row?.start, row?.end, row?.breakMinutes);

        if (!result.valid) {
            errors.push({ index, error: result.error });

            return;
        }

        validRows++;
        totalGrossMinutes += result.grossMinutes;
        totalBreakMinutes += result.breakMinutes;
        totalWorkedMinutes += result.workedMinutes;
    });

    return {
        totalGrossMinutes,
        totalBreakMinutes,
        totalWorkedMinutes,
        validRows,
        totalRows: (rows || []).length,
        errors,
        hasErrors: errors.length > 0,
    };
}

export function formatHoursMinutes(minutes) {
    const total = Math.max(0, Math.round(Number(minutes) || 0));
    const hours = Math.floor(total / 60);
    const rest = total % 60;

    if (hours === 0) {
        return `${rest} min`;
    }

    if (rest === 0) {
        return `${hours} h`;
    }

    return `${hours} h ${rest} min`;
}

export function formatDecimalHours(minutes) {
    const total = Math.max(0, Number(minutes) || 0);

    return `${(total / 60).toFixed(2).replace('.', ',')} h`;
}
