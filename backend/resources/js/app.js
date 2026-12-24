import { basicCalculator, scientificCalculator } from './calculator-ui.js';
import { faviconGenerator, imageCompressor, imageConverter, imageCropper, imageResizer } from './image-tools.js';
import { formatNumberInput } from './number-input.js';
import {
    extractPdfPages,
    imagesToPdf,
    mergePdf,
    pdfToImages,
    removePdfPages,
    rotatePdf,
    splitPdf,
} from './pdf-tools.js';
import {
    addDaysToDate,
    calendarGenerator,
    countdown,
    dateCalculator,
    pomodoroTimer,
    stopwatch,
    subtractDaysFromDate,
    timer,
    workHoursCalculator,
} from './productivity-tools.js';
import {
    colorPicker,
    cssBorderGenerator,
    cssGradientGenerator,
    cssShadowGenerator,
    csvToJson,
    htmlGenerator,
    jsonDiffViewer,
    jsonToCsv,
    regexTester,
    sqlFormatter,
    timestampTester,
    uuidGenerator,
} from './developer-tools.js';
import {
    compoundInterestCalculator,
    inflationCalculator,
    installmentCalculator,
    loanCalculator,
    netSalaryCalculator,
    profitabilityCalculator,
    savingsCalculator,
    tipCalculator,
} from './finance-tools.js';
import {
    apaCitationGenerator,
    gradeCalculator,
    periodicTable,
    readingTimeCalculator,
    romanNumeralConverter,
    scientificNotationCalculator,
    studyFlashcards,
    weightedAverageCalculator,
} from './student-tools.js';
import { qrGenerator } from './qr-generator.js';

document.addEventListener('input', (event) => {
    const input = event.target;

    if (!(input instanceof HTMLInputElement) || !input.matches('[data-number-format]')) {
        return;
    }

    const oldValue = input.value;
    const oldCaret = input.selectionStart ?? oldValue.length;
    const formatted = formatNumberInput(oldValue);

    if (formatted === oldValue) {
        return;
    }

    input.value = formatted;

    if (document.activeElement === input) {
        const significantBefore = oldValue.slice(0, oldCaret).replace(/[^\d,-]/g, '').length;
        let position = 0;
        let seen = 0;

        while (position < formatted.length && seen < significantBefore) {
            if (/[-\d,]/.test(formatted[position])) {
                seen++;
            }

            position++;
        }

        try {
            input.setSelectionRange(position, position);
        } catch {
            // Input types that don't support selection (e.g. number/email) are not used here.
        }
    }
}, true);

document.addEventListener('alpine:init', () => {
    if (!window.Alpine || window.Alpine._herramientasyaCalculatorsRegistered) {
        return;
    }

    window.Alpine._herramientasyaCalculatorsRegistered = true;
    window.Alpine.data('basicCalculator', basicCalculator);
    window.Alpine.data('scientificCalculator', scientificCalculator);
    window.Alpine.data('imageCompressor', imageCompressor);
    window.Alpine.data('imageResizer', imageResizer);
    window.Alpine.data('imageConverter', imageConverter);
    window.Alpine.data('imageCropper', imageCropper);
    window.Alpine.data('faviconGenerator', faviconGenerator);
    window.Alpine.data('qrGenerator', qrGenerator);
    window.Alpine.data('mergePdf', mergePdf);
    window.Alpine.data('splitPdf', splitPdf);
    window.Alpine.data('pdfToImages', pdfToImages);
    window.Alpine.data('imagesToPdf', imagesToPdf);
    window.Alpine.data('rotatePdf', rotatePdf);
    window.Alpine.data('removePdfPages', removePdfPages);
    window.Alpine.data('extractPdfPages', extractPdfPages);
    window.Alpine.data('stopwatch', stopwatch);
    window.Alpine.data('timer', timer);
    window.Alpine.data('pomodoroTimer', pomodoroTimer);
    window.Alpine.data('dateCalculator', dateCalculator);
    window.Alpine.data('addDaysToDate', addDaysToDate);
    window.Alpine.data('subtractDaysFromDate', subtractDaysFromDate);
    window.Alpine.data('calendarGenerator', calendarGenerator);
    window.Alpine.data('countdown', countdown);
    window.Alpine.data('workHoursCalculator', workHoursCalculator);
    window.Alpine.data('regexTester', regexTester);
    window.Alpine.data('sqlFormatter', sqlFormatter);
    window.Alpine.data('uuidGenerator', uuidGenerator);
    window.Alpine.data('colorPicker', colorPicker);
    window.Alpine.data('cssGradientGenerator', cssGradientGenerator);
    window.Alpine.data('cssShadowGenerator', cssShadowGenerator);
    window.Alpine.data('cssBorderGenerator', cssBorderGenerator);
    window.Alpine.data('jsonToCsv', jsonToCsv);
    window.Alpine.data('csvToJson', csvToJson);
    window.Alpine.data('timestampTester', timestampTester);
    window.Alpine.data('htmlGenerator', htmlGenerator);
    window.Alpine.data('jsonDiffViewer', jsonDiffViewer);
    window.Alpine.data('loanCalculator', loanCalculator);
    window.Alpine.data('compoundInterestCalculator', compoundInterestCalculator);
    window.Alpine.data('netSalaryCalculator', netSalaryCalculator);
    window.Alpine.data('installmentCalculator', installmentCalculator);
    window.Alpine.data('profitabilityCalculator', profitabilityCalculator);
    window.Alpine.data('savingsCalculator', savingsCalculator);
    window.Alpine.data('tipCalculator', tipCalculator);
    window.Alpine.data('inflationCalculator', inflationCalculator);
    window.Alpine.data('gradeCalculator', gradeCalculator);
    window.Alpine.data('weightedAverageCalculator', weightedAverageCalculator);
    window.Alpine.data('studyFlashcards', studyFlashcards);
    window.Alpine.data('readingTimeCalculator', readingTimeCalculator);
    window.Alpine.data('apaCitationGenerator', apaCitationGenerator);
    window.Alpine.data('periodicTable', periodicTable);
    window.Alpine.data('romanNumeralConverter', romanNumeralConverter);
    window.Alpine.data('scientificNotationCalculator', scientificNotationCalculator);
});
