import assert from 'node:assert/strict';
import test from 'node:test';
import {
    calculateReadingTime,
    calculateRequiredGrade,
    calculateWeightedAverage,
    decimalFromRoman,
    filterPeriodicElements,
    flashcardsToText,
    formatApaAuthors,
    formatPlainNumber,
    formatReadingTime,
    fromRoman,
    generateApaCitation,
    numberToScientific,
    parseDecimalValue,
    parseScientificNotation,
    romanFromDecimal,
    scientificToNumber,
    shuffleArray,
    toRoman,
    validFlashcards,
} from '../../resources/js/student-utils.js';
import {
    ELEMENT_CATEGORY_LABELS,
    PERIODIC_ELEMENTS,
} from '../../resources/js/student-periodic-table-data.js';

test('calcula la nota necesaria para aprobar según el peso evaluado', () => {
    const needed = calculateRequiredGrade({
        currentGrade: 4,
        evaluatedWeight: 40,
        passingGrade: 6,
        maxGrade: 10,
    });

    assert.equal(needed.error, null);
    assert.equal(needed.remainingWeight, 60);
    assert.equal(needed.required, 7.33);
    assert.equal(needed.possible, true);
    assert.equal(needed.alreadyPassing, false);

    const impossible = calculateRequiredGrade({
        currentGrade: 2,
        evaluatedWeight: 60,
        passingGrade: 6,
        maxGrade: 10,
    });

    assert.equal(impossible.required, 12);
    assert.equal(impossible.possible, false);

    const secured = calculateRequiredGrade({
        currentGrade: 8,
        evaluatedWeight: 80,
        passingGrade: 6,
        maxGrade: 10,
    });

    assert.equal(secured.required, 0);
    assert.equal(secured.alreadyPassing, true);
    assert.equal(secured.possible, true);

    assert.match(calculateRequiredGrade({ currentGrade: 5, evaluatedWeight: 100, passingGrade: 6 }).error, /porcentaje por evaluar/);
    assert.match(calculateRequiredGrade({ currentGrade: 12, evaluatedWeight: 40, passingGrade: 6 }).error, /entre 0 y 10/);
    assert.match(calculateRequiredGrade({ currentGrade: 4, evaluatedWeight: 140, passingGrade: 6 }).error, /entre 0 y 100/);
});

test('calcula promedios ponderados con filas dinámicas', () => {
    const result = calculateWeightedAverage([
        { grade: 8, weight: 30 },
        { grade: 6, weight: 70 },
    ]);

    assert.equal(result.error, null);
    assert.equal(result.average, 6.6);
    assert.equal(result.totalWeight, 100);
    assert.equal(result.rows[0].normalizedWeight, 30);
    assert.equal(result.rows[1].contribution, 4.2);

    const nonHundred = calculateWeightedAverage([
        { grade: 10, weight: 20 },
        { grade: 7, weight: 30 },
        { grade: 8, weight: 50 },
    ]);

    assert.equal(nonHundred.average, 8.1);
    assert.equal(nonHundred.totalWeight, 100);

    const weights = calculateWeightedAverage([
        { grade: 10, weight: 1 },
        { grade: 5, weight: 3 },
    ]);

    assert.equal(weights.average, 6.25);
    assert.equal(weights.rows[0].normalizedWeight, 25);
    assert.equal(weights.rows[1].normalizedWeight, 75);

    assert.match(calculateWeightedAverage([]).error, /al menos una nota/);
    assert.match(calculateWeightedAverage([{ grade: 8, weight: 0 }]).error, /mayor que cero/);
    assert.match(calculateWeightedAverage([{ grade: -1, weight: 50 }]).error, /no es válida/);
});

test('valida, baraja y exporta fichas de estudio', () => {
    const cards = [
        { question: ' ¿Capital de Francia? ', answer: ' París ' },
        { question: 'Sin respuesta', answer: '   ' },
        { question: '', answer: '' },
        { question: '2 + 2', answer: '4' },
    ];

    const valid = validFlashcards(cards);

    assert.equal(valid.length, 2);
    assert.deepEqual(valid[0], { question: '¿Capital de Francia?', answer: 'París' });

    const original = ['a', 'b', 'c', 'd'];
    const shuffled = shuffleArray(original);

    assert.notEqual(shuffled, original);
    assert.deepEqual([...shuffled].sort(), ['a', 'b', 'c', 'd']);
    assert.deepEqual(original, ['a', 'b', 'c', 'd']);

    assert.equal(
        flashcardsToText(cards),
        '1. ¿Capital de Francia?\nR: París\n\n2. 2 + 2\nR: 4',
    );
});

test('estima tiempo de lectura con velocidad configurable', () => {
    const result = calculateReadingTime('Hola mundo. Esto es una prueba.', 200);

    assert.equal(result.error, null);
    assert.equal(result.words, 6);
    assert.equal(result.sentences, 2);
    assert.equal(result.paragraphs, 1);
    assert.equal(result.characters, 31);
    assert.equal(result.seconds, 2);
    assert.equal(result.formatted, '2 s');

    const longText = calculateReadingTime('palabra '.repeat(200), 200);

    assert.equal(longText.words, 200);
    assert.equal(longText.seconds, 60);
    assert.equal(longText.minutes, 1);
    assert.equal(longText.formatted, '1 min');

    const paragraphs = calculateReadingTime('Primer párrafo.\n\nSegundo párrafo con más texto.', 200);

    assert.equal(paragraphs.paragraphs, 2);
    assert.equal(paragraphs.sentences, 2);

    assert.equal(formatReadingTime(90), '1 min 30 s');
    assert.equal(formatReadingTime(3661), '1 h 1 min 1 s');
    assert.equal(formatReadingTime(0), '0 s');
    assert.equal(calculateReadingTime('', 200).words, 0);
    assert.match(calculateReadingTime('hola', 20).error, /entre 50 y 1000/);
});

test('genera referencias APA para libros, artículos y páginas web', () => {
    assert.equal(
        formatApaAuthors("García, Juan\nPérez, Ana María"),
        'García, J., & Pérez, A. M.',
    );
    assert.equal(formatApaAuthors('UNESCO'), 'UNESCO');
    assert.equal(
        formatApaAuthors("García, Juan\nPérez, Ana\nLópez, María-José"),
        'García, J., Pérez, A., & López, M.-J.',
    );

    const book = generateApaCitation({
        type: 'book',
        authors: "García, Juan\nPérez, Ana María",
        year: '2020',
        title: 'Aprender a estudiar',
        edition: '2',
        publisher: 'Editorial Educación',
    });

    assert.equal(book.error, null);
    assert.equal(
        book.text,
        'García, J., & Pérez, A. M. (2020). Aprender a estudiar (2 ed.). Editorial Educación.',
    );
    assert.match(book.html, /<em>Aprender a estudiar<\/em>/);

    const article = generateApaCitation({
        type: 'article',
        authors: 'Pérez, Ana',
        year: '2022',
        title: 'Estudio sobre hábitos',
        journal: 'Revista de Educación',
        volume: '15',
        issue: '2',
        pages: '45-67',
        doi: '10.1234/abc',
    });

    assert.equal(article.error, null);
    assert.equal(
        article.text,
        'Pérez, A. (2022). Estudio sobre hábitos. Revista de Educación, 15(2), 45-67. https://doi.org/10.1234/abc',
    );
    assert.match(article.html, /<em>Revista de Educación<\/em>, <em>15<\/em>\(2\)/);

    const webpage = generateApaCitation({
        type: 'webpage',
        authors: 'Ministerio de Educación',
        year: '2024',
        title: 'Guía de estudio',
        siteName: 'Ministerio de Educación',
        url: 'https://ejemplo.com/guia',
    });

    assert.equal(webpage.error, null);
    assert.equal(
        webpage.text,
        'Ministerio de Educación. (2024). Guía de estudio. Ministerio de Educación. https://ejemplo.com/guia',
    );
    assert.match(webpage.html, /<em>Guía de estudio<\/em>/);

    const anonymous = generateApaCitation({
        type: 'webpage',
        authors: '',
        year: '',
        title: 'Guía rápida',
        siteName: 'Sitio',
        url: 'https://ejemplo.com',
    });

    assert.equal(anonymous.error, null);
    assert.equal(anonymous.text, 'Guía rápida. (s. f.). Sitio. https://ejemplo.com');

    assert.match(generateApaCitation({ type: 'book', authors: 'García, J.', title: 'Libro' }).error, /editorial/);
    assert.match(generateApaCitation({ type: 'book', authors: '', title: 'Libro', publisher: 'Ed' }).error, /autor/);
    assert.match(generateApaCitation({ type: 'webpage', authors: 'A', title: 'Página', year: '2024' }).error, /URL/);
    assert.match(generateApaCitation({ type: 'book', authors: 'A, B', title: 'Libro', publisher: 'Ed', year: '20' }).error, /cuatro dígitos/);
});

test('contiene los 118 elementos y filtra la tabla periódica', () => {
    assert.equal(PERIODIC_ELEMENTS.length, 118);
    assert.equal(new Set(PERIODIC_ELEMENTS.map((element) => element.number)).size, 118);
    assert.equal(new Set(PERIODIC_ELEMENTS.map((element) => element.symbol)).size, 118);
    assert.equal(PERIODIC_ELEMENTS[0].number, 1);
    assert.equal(PERIODIC_ELEMENTS[0].symbol, 'H');
    assert.equal(PERIODIC_ELEMENTS[0].name, 'Hidrógeno');
    assert.equal(PERIODIC_ELEMENTS.at(-1).number, 118);
    assert.equal(PERIODIC_ELEMENTS.at(-1).symbol, 'Og');
    assert.equal(ELEMENT_CATEGORY_LABELS.lantanido, 'Lantánido');

    assert.equal(filterPeriodicElements(PERIODIC_ELEMENTS, 'hidrogeno').length, 1);
    assert.equal(filterPeriodicElements(PERIODIC_ELEMENTS, 'hierro')[0].symbol, 'Fe');
    assert.equal(filterPeriodicElements(PERIODIC_ELEMENTS, '26')[0].symbol, 'Fe');
    assert.equal(filterPeriodicElements(PERIODIC_ELEMENTS, 'Au')[0].name, 'Oro');
    assert.equal(filterPeriodicElements(PERIODIC_ELEMENTS, '', 'gasnoble').length, 7);
    assert.equal(filterPeriodicElements(PERIODIC_ELEMENTS, 'fe', 'gasnoble').length, 0);
    assert.equal(filterPeriodicElements(PERIODIC_ELEMENTS, '', 'all').length, 118);
});

test('convierte números romanos en ambos sentidos con validación estricta', () => {
    assert.equal(toRoman(1), 'I');
    assert.equal(toRoman(4), 'IV');
    assert.equal(toRoman(9), 'IX');
    assert.equal(toRoman(14), 'XIV');
    assert.equal(toRoman(40), 'XL');
    assert.equal(toRoman(90), 'XC');
    assert.equal(toRoman(400), 'CD');
    assert.equal(toRoman(900), 'CM');
    assert.equal(toRoman(1994), 'MCMXCIV');
    assert.equal(toRoman(2026), 'MMXXVI');
    assert.equal(toRoman(3999), 'MMMCMXCIX');
    assert.equal(toRoman(0), null);
    assert.equal(toRoman(4000), null);
    assert.equal(toRoman(1.5), null);

    assert.equal(fromRoman('MCMXCIV'), 1994);
    assert.equal(fromRoman('mmxxvi'), 2026);
    assert.equal(fromRoman('IV'), 4);
    assert.equal(fromRoman('IIII'), null);
    assert.equal(fromRoman('IC'), null);
    assert.equal(fromRoman('ABC'), null);
    assert.equal(fromRoman(''), null);

    assert.deepEqual(romanFromDecimal('2026'), { error: null, result: 'MMXXVI' });
    assert.equal(romanFromDecimal('').result, '');
    assert.match(romanFromDecimal('4000').error, /entre 1 y 3999/);
    assert.deepEqual(decimalFromRoman('mmxxvi'), { error: null, result: '2026' });
    assert.equal(decimalFromRoman('').result, '');
    assert.match(decimalFromRoman('IIII').error, /válido/);
});

test('convierte números decimales y notación científica', () => {
    const scientific = numberToScientific(12345, 2);

    assert.equal(scientific.error, null);
    assert.equal(scientific.coefficient, 1.23);
    assert.equal(scientific.exponent, 4);
    assert.equal(scientific.scientific, '1,23 × 10^4');
    assert.equal(scientific.eNotation, '1.23e+4');

    assert.equal(numberToScientific(0, 4).scientific, '0 × 10^0');
    assert.equal(numberToScientific(-0.0045, 3).scientific, '-4,5 × 10^-3');
    assert.equal(numberToScientific(9.999, 2).scientific, '1 × 10^1');
    assert.equal(numberToScientific(1000, 2).scientific, '1 × 10^3');

    assert.deepEqual(parseScientificNotation('1,23 × 10^4'), { error: null, value: 12300 });
    assert.deepEqual(parseScientificNotation('1.23e-3'), { error: null, value: 0.00123 });
    assert.equal(parseScientificNotation('abc').value, null);
    assert.equal(parseDecimalValue('1.234,5').value, 1234.5);
    assert.equal(parseDecimalValue('1,5 × 10^3').value, 1500);
    assert.equal(parseDecimalValue('').error, null);

    const decimal = scientificToNumber('1,23 × 10^4');

    assert.equal(decimal.error, null);
    assert.equal(decimal.value, 12300);
    assert.equal(decimal.decimal, '12.300');
    assert.equal(scientificToNumber('1.23e-3').decimal, '0,00123');
    assert.equal(scientificToNumber('5').decimal, '5');
    assert.equal(scientificToNumber('').value, null);
    assert.match(scientificToNumber('abc').error, /notación científica válida/);
    assert.equal(formatPlainNumber(12300), '12.300');
});
