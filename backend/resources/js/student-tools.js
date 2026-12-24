import { formatDecimal, parseFinanceNumber } from './finance-utils.js';
import {
    ELEMENT_CATEGORY_LABELS,
    ELEMENT_CATEGORY_ORDER,
    PERIODIC_ELEMENTS,
} from './student-periodic-table-data.js';
import {
    calculateReadingTime,
    calculateRequiredGrade,
    calculateWeightedAverage,
    decimalFromRoman,
    filterPeriodicElements,
    flashcardsToText,
    generateApaCitation,
    numberToScientific,
    parseDecimalValue,
    romanFromDecimal,
    scientificToNumber,
    shuffleArray,
    validFlashcards,
} from './student-utils.js';

const ELEMENT_CLASSES = {
    alcalino: 'border-rose-300/70 bg-rose-100 text-rose-950 hover:bg-rose-200',
    alcalinoterreo: 'border-orange-300/70 bg-orange-100 text-orange-950 hover:bg-orange-200',
    transicion: 'border-amber-300/70 bg-amber-100 text-amber-950 hover:bg-amber-200',
    postransicion: 'border-lime-300/70 bg-lime-100 text-lime-950 hover:bg-lime-200',
    metaloide: 'border-emerald-300/70 bg-emerald-100 text-emerald-950 hover:bg-emerald-200',
    nometal: 'border-sky-300/70 bg-sky-100 text-sky-950 hover:bg-sky-200',
    halogeno: 'border-cyan-300/70 bg-cyan-100 text-cyan-950 hover:bg-cyan-200',
    gasnoble: 'border-violet-300/70 bg-violet-100 text-violet-950 hover:bg-violet-200',
    lantanido: 'border-fuchsia-300/70 bg-fuchsia-100 text-fuchsia-950 hover:bg-fuchsia-200',
    actinido: 'border-pink-300/70 bg-pink-100 text-pink-950 hover:bg-pink-200',
};

function parseOptional(value, fallback = 0) {
    const parsed = parseFinanceNumber(value);

    return parsed === null ? fallback : parsed;
}

function copyText(value) {
    if (typeof navigator === 'undefined' || !navigator.clipboard?.writeText) {
        return;
    }

    navigator.clipboard.writeText(String(value)).catch(() => {});
}

function downloadText(filename, content, mime = 'text/plain;charset=utf-8') {
    if (typeof document === 'undefined' || typeof URL === 'undefined') {
        return;
    }

    const blob = new Blob([content], { type: mime });
    const url = URL.createObjectURL(blob);
    const anchor = document.createElement('a');

    anchor.href = url;
    anchor.download = filename;
    anchor.click();
    URL.revokeObjectURL(url);
}

export function gradeCalculator() {
    return {
        num(value, maxDecimals = 2) {
            return formatDecimal(value, maxDecimals);
        },
        currentGrade: '4',
        evaluatedWeight: '40',
        passingGrade: '6',
        maxGrade: '10',

        get result() {
            return calculateRequiredGrade({
                currentGrade: parseFinanceNumber(this.currentGrade),
                evaluatedWeight: parseFinanceNumber(this.evaluatedWeight),
                passingGrade: parseFinanceNumber(this.passingGrade),
                maxGrade: parseOptional(this.maxGrade, 10),
            });
        },

        loadExample() {
            this.currentGrade = '4';
            this.evaluatedWeight = '40';
            this.passingGrade = '6';
            this.maxGrade = '10';
        },

        clear() {
            this.currentGrade = '';
            this.evaluatedWeight = '';
            this.passingGrade = '';
            this.maxGrade = '10';
        },
    };
}

export function weightedAverageCalculator() {
    let nextId = 4;

    return {
        num(value, maxDecimals = 2) {
            return formatDecimal(value, maxDecimals);
        },
        rows: [
            { id: 1, grade: '8', weight: '30' },
            { id: 2, grade: '7', weight: '30' },
            { id: 3, grade: '9', weight: '40' },
        ],

        get result() {
            return calculateWeightedAverage(this.rows.map((row) => ({
                grade: parseFinanceNumber(row.grade),
                weight: parseFinanceNumber(row.weight),
            })));
        },

        addRow() {
            this.rows.push({ id: nextId++, grade: '', weight: '' });
        },

        removeRow(index) {
            if (this.rows.length <= 1) {
                return;
            }

            this.rows.splice(index, 1);
        },

        loadExample() {
            this.rows = [
                { id: nextId++, grade: '8', weight: '30' },
                { id: nextId++, grade: '7', weight: '30' },
                { id: nextId++, grade: '9', weight: '40' },
            ];
        },

        clear() {
            this.rows = [{ id: nextId++, grade: '', weight: '' }];
        },
    };
}

export function studyFlashcards() {
    let nextId = 3;

    return {
        mode: 'edit',
        cards: [
            { id: 1, question: '¿Cuál es la capital de Francia?', answer: 'París' },
            { id: 2, question: '¿Cuánto es 7 × 8?', answer: '56' },
        ],
        studyDeck: [],
        studyIndex: 0,
        showAnswer: false,
        error: '',
        copied: false,

        get validCards() {
            return validFlashcards(this.cards);
        },

        get currentCard() {
            return this.studyDeck[this.studyIndex] ?? null;
        },

        get progressLabel() {
            if (this.studyDeck.length === 0) {
                return '0 / 0';
            }

            return `${this.studyIndex + 1} / ${this.studyDeck.length}`;
        },

        addCard() {
            this.cards.push({ id: nextId++, question: '', answer: '' });
        },

        removeCard(index) {
            if (this.cards.length <= 1) {
                this.cards[0] = { id: nextId++, question: '', answer: '' };

                return;
            }

            this.cards.splice(index, 1);
        },

        startStudy() {
            const deck = validFlashcards(this.cards);

            if (deck.length === 0) {
                this.error = 'Añade al menos una ficha con pregunta y respuesta.';

                return;
            }

            this.error = '';
            this.studyDeck = deck;
            this.studyIndex = 0;
            this.showAnswer = false;
            this.mode = 'study';
        },

        exitStudy() {
            this.mode = 'edit';
            this.error = '';
        },

        toggleAnswer() {
            this.showAnswer = !this.showAnswer;
        },

        nextCard() {
            if (this.studyDeck.length === 0) {
                return;
            }

            this.studyIndex = (this.studyIndex + 1) % this.studyDeck.length;
            this.showAnswer = false;
        },

        previousCard() {
            if (this.studyDeck.length === 0) {
                return;
            }

            this.studyIndex = (this.studyIndex - 1 + this.studyDeck.length) % this.studyDeck.length;
            this.showAnswer = false;
        },

        shuffleStudy() {
            this.studyDeck = shuffleArray(this.studyDeck);
            this.studyIndex = 0;
            this.showAnswer = false;
        },

        copyText() {
            const text = flashcardsToText(this.cards);

            if (text === '') {
                return;
            }

            copyText(text);
            this.copied = true;
            window.setTimeout(() => {
                this.copied = false;
            }, 1500);
        },

        download() {
            const text = flashcardsToText(this.cards);

            if (text === '') {
                return;
            }

            downloadText('fichas-de-estudio.txt', text);
        },

        loadExample() {
            this.mode = 'edit';
            this.error = '';
            this.cards = [
                { id: nextId++, question: '¿Qué estudia la fotosíntesis?', answer: 'El proceso por el que las plantas producen glucosa usando luz solar.' },
                { id: nextId++, question: '¿Cuál es la fórmula del área de un triángulo?', answer: 'Área = (base × altura) ÷ 2' },
                { id: nextId++, question: '¿En qué año se publicó el Quijote?', answer: 'En 1605 (primera parte).' },
            ];
        },

        clear() {
            this.mode = 'edit';
            this.error = '';
            this.studyDeck = [];
            this.studyIndex = 0;
            this.showAnswer = false;
            this.cards = [{ id: nextId++, question: '', answer: '' }];
        },
    };
}

export function readingTimeCalculator() {
    return {
        num(value, maxDecimals = 2) {
            return formatDecimal(value, maxDecimals);
        },
        text: '',
        wpm: '200',

        get result() {
            return calculateReadingTime(this.text, parseOptional(this.wpm, 0));
        },

        loadExample() {
            this.wpm = '200';
            this.text = 'La lectura regular mejora la comprensión, amplía el vocabulario y ayuda a organizar mejor las ideas. Para leer con más eficacia, conviene dividir el texto en objetivos pequeños, tomar notas breves y repasar lo aprendido al terminar cada sección.';
        },

        clear() {
            this.text = '';
            this.wpm = '200';
        },
    };
}

export function apaCitationGenerator() {
    const defaults = {
        type: 'book',
        authors: 'García, Juan\nPérez, Ana María',
        year: '2020',
        title: 'Aprender a estudiar',
        edition: '2',
        publisher: 'Editorial Educación',
        journal: 'Revista de Educación',
        volume: '15',
        issue: '2',
        pages: '45-67',
        doi: '10.1234/abc',
        siteName: 'Ministerio de Educación',
        url: 'https://ejemplo.com/guia',
    };

    return {
        ...defaults,
        copied: false,

        get result() {
            return generateApaCitation({
                type: this.type,
                authors: this.authors,
                year: this.year,
                title: this.title,
                edition: this.edition,
                publisher: this.publisher,
                journal: this.journal,
                volume: this.volume,
                issue: this.issue,
                pages: this.pages,
                doi: this.doi,
                siteName: this.siteName,
                url: this.url,
            });
        },

        loadExample() {
            const selectedType = this.type;

            Object.assign(this, defaults);
            this.type = selectedType;

            if (this.type === 'article') {
                this.authors = 'Pérez, Ana';
                this.year = '2022';
                this.title = 'Estudio sobre hábitos de lectura';
                this.journal = 'Revista de Educación';
                this.volume = '15';
                this.issue = '2';
                this.pages = '45-67';
                this.doi = '10.1234/abc';
            } else if (this.type === 'webpage') {
                this.authors = 'Ministerio de Educación';
                this.year = '2024';
                this.title = 'Guía de estudio';
                this.siteName = 'Ministerio de Educación';
                this.url = 'https://ejemplo.com/guia';
            }
        },

        async copy() {
            const result = this.result;

            if (result.error || result.text === '') {
                return;
            }

            if (
                typeof navigator !== 'undefined'
                && navigator.clipboard?.write
                && typeof ClipboardItem !== 'undefined'
            ) {
                try {
                    await navigator.clipboard.write([
                        new ClipboardItem({
                            'text/html': new Blob([result.html], { type: 'text/html' }),
                            'text/plain': new Blob([result.text], { type: 'text/plain' }),
                        }),
                    ]);
                    this.copied = true;
                    window.setTimeout(() => {
                        this.copied = false;
                    }, 1500);

                    return;
                } catch {
                    // Fall back to plain text below.
                }
            }

            copyText(result.text);
            this.copied = true;
            window.setTimeout(() => {
                this.copied = false;
            }, 1500);
        },

        clear() {
            this.type = 'book';
            this.authors = '';
            this.year = '';
            this.title = '';
            this.edition = '';
            this.publisher = '';
            this.journal = '';
            this.volume = '';
            this.issue = '';
            this.pages = '';
            this.doi = '';
            this.siteName = '';
            this.url = '';
        },
    };
}

export function periodicTable() {
    return {
        elements: PERIODIC_ELEMENTS,
        categories: ELEMENT_CATEGORY_ORDER,
        categoryLabels: ELEMENT_CATEGORY_LABELS,
        query: '',
        category: 'all',
        selectedNumber: 6,

        get filtered() {
            return filterPeriodicElements(PERIODIC_ELEMENTS, this.query, this.category);
        },

        get filteredCount() {
            return this.filtered.length;
        },

        get visibleSet() {
            return new Set(this.filtered.map((element) => element.number));
        },

        get selectedElement() {
            return PERIODIC_ELEMENTS.find((element) => element.number === this.selectedNumber) ?? PERIODIC_ELEMENTS[0];
        },

        get mainElements() {
            return PERIODIC_ELEMENTS.filter((element) => element.group !== null);
        },

        get lanthanides() {
            return PERIODIC_ELEMENTS.filter((element) => element.category === 'lantanido');
        },

        get actinides() {
            return PERIODIC_ELEMENTS.filter((element) => element.category === 'actinido');
        },

        categoryLabel(category) {
            return ELEMENT_CATEGORY_LABELS[category] ?? category;
        },

        categoryClass(category) {
            return ELEMENT_CLASSES[category] ?? ELEMENT_CLASSES.nometal;
        },

        elementClass(element) {
            const base = this.categoryClass(element.category);
            const selected = element.number === this.selectedElement.number
                ? ' ring-2 ring-stone-950 ring-offset-1'
                : '';
            const dimmed = this.visibleSet.has(element.number) ? '' : ' opacity-20';

            return `${base}${selected}${dimmed}`;
        },

        selectElement(element) {
            this.selectedNumber = element.number;
        },

        clearFilters() {
            this.query = '';
            this.category = 'all';
        },
    };
}

export function romanNumeralConverter() {
    return {
        decimal: '2026',
        roman: 'MMXXVI',

        get decimalResult() {
            return romanFromDecimal(this.decimal);
        },

        get romanResult() {
            return decimalFromRoman(this.roman);
        },

        loadExample() {
            this.decimal = '2026';
            this.roman = 'MMXXVI';
        },

        clear() {
            this.decimal = '';
            this.roman = '';
        },
    };
}

export function scientificNotationCalculator() {
    return {
        decimal: '12345',
        decimals: '4',
        scientific: '1,2345 × 10^4',

        get toScientific() {
            const parsed = parseDecimalValue(this.decimal);

            if (parsed.error) {
                return { error: parsed.error, coefficient: null, exponent: null, scientific: '', eNotation: '' };
            }

            if (parsed.value === null) {
                return { error: null, coefficient: null, exponent: null, scientific: '', eNotation: '' };
            }

            return numberToScientific(parsed.value, Number(this.decimals));
        },

        get fromScientific() {
            return scientificToNumber(this.scientific);
        },

        loadExample() {
            this.decimal = '12345';
            this.decimals = '4';
            this.scientific = '1,2345 × 10^4';
        },

        clear() {
            this.decimal = '';
            this.decimals = '4';
            this.scientific = '';
        },
    };
}
