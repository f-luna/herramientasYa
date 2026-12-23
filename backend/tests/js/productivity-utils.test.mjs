import assert from 'node:assert/strict';
import test from 'node:test';
import {
    addDays,
    buildCalendarMonth,
    calculateWorkShift,
    countdownParts,
    daysBetween,
    formatDecimalHours,
    formatHoursMinutes,
    formatLocalDateTimeValue,
    formatLongDate,
    formatLongDateTime,
    formatShortDate,
    formatStopwatch,
    formatTimer,
    parseIsoDate,
    parseLocalDateTime,
    parseTimeToMinutes,
    summarizeDateRange,
    summarizeDateShift,
    summarizeWorkShifts,
    todayIso,
    weekdayLabels,
} from '../../resources/js/productivity-utils.js';

test('formatea cronómetro con centésimas y temporizador en formato reloj', () => {
    assert.equal(formatStopwatch(0), '00:00:00,00');
    assert.equal(formatStopwatch(123456), '00:02:03,45');
    assert.equal(formatStopwatch(3661230), '01:01:01,23');
    assert.equal(formatStopwatch(-5), '00:00:00,00');

    assert.equal(formatTimer(0), '00:00');
    assert.equal(formatTimer(1000), '00:01');
    assert.equal(formatTimer(25000), '00:25');
    assert.equal(formatTimer(59001), '01:00');
    assert.equal(formatTimer(3600000), '01:00:00');
    assert.equal(formatTimer(-10), '00:00');
});

test('valida y opera fechas civiles sin desfase de zona horaria', () => {
    assert.ok(parseIsoDate('2024-02-29'));
    assert.equal(parseIsoDate('2023-02-29'), null);
    assert.equal(parseIsoDate('2026-13-01'), null);
    assert.equal(parseIsoDate('23/12/2026'), null);

    assert.equal(addDays('2024-02-28', 1), '2024-02-29');
    assert.equal(addDays('2024-02-28', 2), '2024-03-01');
    assert.equal(addDays('2025-12-31', 1), '2026-01-01');
    assert.equal(addDays('2026-01-01', -1), '2025-12-31');
    assert.equal(addDays('2026-12-23', 0), '2026-12-23');
    assert.equal(addDays('fecha-mala', 5), null);

    assert.equal(daysBetween('2026-01-01', '2026-01-31'), 30);
    assert.equal(daysBetween('2026-01-31', '2026-01-01'), -30);
    assert.equal(daysBetween('2024-02-28', '2024-03-01'), 2);
    assert.equal(daysBetween('2026-12-23', '2026-12-23'), 0);
    assert.equal(daysBetween('', '2026-12-23'), null);

    assert.equal(formatLongDate('2026-12-23'), 'Miércoles, 23 de diciembre de 2026');
    assert.equal(formatShortDate('2026-12-23'), '23/12/2026');
    assert.equal(formatLongDate('2026-02-30'), '');
    assert.equal(todayIso(new Date(2026, 11, 23, 10, 0)), '2026-12-23');
});

test('resume rangos de fechas con opción de incluir el día final', () => {
    const range = summarizeDateRange('2026-12-23', '2026-12-30');

    assert.equal(range.ready, true);
    assert.equal(range.diff, 7);
    assert.equal(range.count, 7);
    assert.equal(range.weeks, 1);
    assert.equal(range.days, 0);
    assert.equal(range.reverse, false);

    const inclusive = summarizeDateRange('2026-12-23', '2026-12-30', { includeEnd: true });

    assert.equal(inclusive.count, 8);
    assert.equal(inclusive.weeks, 1);
    assert.equal(inclusive.days, 1);

    const reverse = summarizeDateRange('2026-12-30', '2026-12-23');

    assert.equal(reverse.diff, -7);
    assert.equal(reverse.count, 7);
    assert.equal(reverse.reverse, true);
    assert.match(reverse.description, /anterior/);

    const same = summarizeDateRange('2026-12-23', '2026-12-23', { includeEnd: true });

    assert.equal(same.count, 1);
    assert.equal(same.same, true);
    assert.match(same.description, /mismo día/);

    assert.equal(summarizeDateRange('', '2026-12-23').ready, false);
    assert.match(summarizeDateRange('2026-02-30', '2026-12-23').error, /válidas/);
});

test('suma y resta días con validación y explicación', () => {
    const add = summarizeDateShift('2026-12-23', '10', 'add');

    assert.equal(add.ready, true);
    assert.equal(add.iso, '2027-01-02');
    assert.equal(add.longDate, 'Sábado, 2 de enero de 2027');
    assert.equal(add.description, '23/12/2026 + 10 días = 02/01/2027');

    const subtract = summarizeDateShift('2026-01-02', '2', 'subtract');

    assert.equal(subtract.iso, '2025-12-31');
    assert.equal(subtract.description, '02/01/2026 − 2 días = 31/12/2025');

    assert.equal(summarizeDateShift('2026-12-23', '0', 'add').iso, '2026-12-23');
    assert.match(summarizeDateShift('2026-12-23', '1.5', 'add').error, /entero/);
    assert.match(summarizeDateShift('2026-12-23', '-3', 'subtract').error, /entero/);
    assert.match(summarizeDateShift('2026-12-23', '1000001', 'add').error, /máximo/);
    assert.equal(summarizeDateShift('', '5', 'add').ready, false);
});

test('genera calendarios mensuales con inicio de semana configurable', () => {
    const calendar = buildCalendarMonth(2026, 0, { weekStartsOn: 1, today: '2026-01-15' });

    assert.equal(calendar.title, 'Enero 2026');
    assert.deepEqual(calendar.weekdays, ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom']);
    assert.equal(calendar.weeks.length, 5);
    assert.deepEqual(calendar.weeks[0].slice(0, 3), [null, null, null]);
    assert.equal(calendar.weeks[0][3].day, 1);
    assert.equal(calendar.weeks[0][3].iso, '2026-01-01');
    assert.equal(calendar.weeks[0][3].isToday, false);

    const todayCell = calendar.weeks.flat().find((cell) => cell?.isToday);

    assert.equal(todayCell.day, 15);

    const sundayStart = buildCalendarMonth(2026, 0, { weekStartsOn: 0 });

    assert.deepEqual(sundayStart.weekdays, ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb']);
    assert.equal(sundayStart.weeks[0][4].day, 1);

    const leap = buildCalendarMonth(2024, 1);
    const leapCells = leap.weeks.flat().filter(Boolean);

    assert.equal(leapCells.length, 29);
    assert.equal(leapCells.at(-1).iso, '2024-02-29');

    assert.equal(buildCalendarMonth(2026, 12), null);
    assert.deepEqual(weekdayLabels(1), ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom']);
});

test('descompone cuentas regresivas y formatea fecha y hora', () => {
    const now = 1_000_000;
    const target = now + (1000 * ((86400) + (2 * 3600) + (3 * 60) + 4));
    const parts = countdownParts(target, now);

    assert.equal(parts.expired, false);
    assert.equal(parts.days, 1);
    assert.equal(parts.hours, 2);
    assert.equal(parts.minutes, 3);
    assert.equal(parts.seconds, 4);

    assert.equal(countdownParts(now + 1500, now).seconds, 2);
    assert.equal(countdownParts(now, now).expired, true);
    assert.equal(countdownParts(now - 1, now).expired, true);
    assert.equal(countdownParts(Number.NaN, now), null);

    assert.equal(formatLocalDateTimeValue(new Date(2026, 11, 23, 9, 5)), '2026-12-23T09:05');
    assert.equal(
        parseLocalDateTime('2026-12-23T09:05'),
        new Date(2026, 11, 23, 9, 5).getTime(),
    );
    assert.equal(parseLocalDateTime('2026-02-30T10:00'), null);
    assert.equal(parseLocalDateTime(''), null);
    assert.equal(
        formatLongDateTime(new Date(2026, 11, 23, 9, 5).getTime()),
        'Miércoles, 23 de diciembre de 2026 a las 09:05',
    );
});

test('calcula jornadas laborales, descansos y cruces de medianoche', () => {
    assert.equal(parseTimeToMinutes('09:30'), 570);
    assert.equal(parseTimeToMinutes('00:00'), 0);
    assert.equal(parseTimeToMinutes('23:59'), 1439);
    assert.equal(parseTimeToMinutes('24:00'), null);
    assert.equal(parseTimeToMinutes('09:60'), null);

    const standard = calculateWorkShift('09:00', '17:00', '60');

    assert.equal(standard.valid, true);
    assert.equal(standard.grossMinutes, 480);
    assert.equal(standard.breakMinutes, 60);
    assert.equal(standard.workedMinutes, 420);
    assert.equal(standard.overnight, false);

    const overnight = calculateWorkShift('22:00', '06:00', '30');

    assert.equal(overnight.valid, true);
    assert.equal(overnight.grossMinutes, 480);
    assert.equal(overnight.workedMinutes, 450);
    assert.equal(overnight.overnight, true);

    assert.equal(calculateWorkShift('09:00', '17:00', '').breakMinutes, 0);
    assert.match(calculateWorkShift('09:00', '09:00', '0').error, /iguales/);
    assert.match(calculateWorkShift('09:00', '10:00', '90').error, /descanso/);
    assert.match(calculateWorkShift('09:00', '17:00', 'abc').error, /entero/);
    assert.match(calculateWorkShift('25:00', '17:00', '0').error, /horas válidas/);
});

test('suma varias jornadas e informa filas con error', () => {
    const summary = summarizeWorkShifts([
        { start: '09:00', end: '17:00', breakMinutes: '60' },
        { start: '22:00', end: '06:00', breakMinutes: '30' },
    ]);

    assert.equal(summary.validRows, 2);
    assert.equal(summary.hasErrors, false);
    assert.equal(summary.totalGrossMinutes, 960);
    assert.equal(summary.totalBreakMinutes, 90);
    assert.equal(summary.totalWorkedMinutes, 870);

    const withError = summarizeWorkShifts([
        { start: '09:00', end: '17:00', breakMinutes: '60' },
        { start: '10:00', end: '10:00', breakMinutes: '0' },
    ]);

    assert.equal(withError.validRows, 1);
    assert.equal(withError.totalWorkedMinutes, 420);
    assert.equal(withError.hasErrors, true);
    assert.equal(withError.errors[0].index, 1);

    assert.equal(formatHoursMinutes(0), '0 min');
    assert.equal(formatHoursMinutes(30), '30 min');
    assert.equal(formatHoursMinutes(60), '1 h');
    assert.equal(formatHoursMinutes(90), '1 h 30 min');
    assert.equal(formatHoursMinutes(870), '14 h 30 min');
    assert.equal(formatDecimalHours(420), '7,00 h');
    assert.equal(formatDecimalHours(450), '7,50 h');
});
