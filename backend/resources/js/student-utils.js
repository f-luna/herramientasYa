import { formatDecimal, parseFinanceNumber } from './finance-utils.js';

function round(value, decimals = 2) {
    if (!Number.isFinite(value)) {
        return 0;
    }

    const factor = 10 ** decimals;

    return Math.round((value + Number.EPSILON * Math.sign(value || 1)) * factor) / factor;
}

function escapeHtml(value) {
    return String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');
}

export function calculateRequiredGrade({ currentGrade, evaluatedWeight, passingGrade, maxGrade = 10 }) {
    const empty = {
        error: null,
        required: null,
        requiredRaw: null,
        remainingWeight: null,
        alreadyPassing: false,
        possible: null,
    };

    if (!Number.isFinite(maxGrade) || maxGrade === null || maxGrade <= 0) {
        return { ...empty, error: 'La nota máxima debe ser mayor que cero.' };
    }

    if (!Number.isFinite(currentGrade) || currentGrade === null || currentGrade < 0 || currentGrade > maxGrade) {
        return { ...empty, error: `La nota actual debe estar entre 0 y ${maxGrade}.` };
    }

    if (!Number.isFinite(passingGrade) || passingGrade === null || passingGrade <= 0 || passingGrade > maxGrade) {
        return { ...empty, error: `La nota para aprobar debe estar entre 0 y ${maxGrade}.` };
    }

    if (!Number.isFinite(evaluatedWeight) || evaluatedWeight === null || evaluatedWeight < 0 || evaluatedWeight > 100) {
        return { ...empty, error: 'El porcentaje evaluado debe estar entre 0 y 100.' };
    }

    const remainingWeight = 100 - evaluatedWeight;

    if (remainingWeight <= 0) {
        return { ...empty, error: 'No queda porcentaje por evaluar. Reduce el peso ya evaluado.' };
    }

    const requiredRaw = ((passingGrade * 100) - (currentGrade * evaluatedWeight)) / remainingWeight;

    if (!Number.isFinite(requiredRaw)) {
        return { ...empty, error: 'Los valores introducidos producen un resultado no válido.' };
    }

    return {
        error: null,
        required: round(Math.max(0, requiredRaw)),
        requiredRaw: round(requiredRaw),
        remainingWeight: round(remainingWeight),
        alreadyPassing: requiredRaw <= 0,
        possible: requiredRaw <= maxGrade + 1e-9,
        maxGrade,
        passingGrade,
    };
}

export function calculateWeightedAverage(rows = []) {
    const empty = { error: null, average: null, totalWeight: null, rows: [] };

    if (!Array.isArray(rows) || rows.length === 0) {
        return { ...empty, error: 'Añade al menos una nota y su peso.' };
    }

    const parsed = [];
    let totalWeight = 0;
    let weightedSum = 0;

    for (let index = 0; index < rows.length; index++) {
        const grade = rows[index]?.grade;
        const weight = rows[index]?.weight;

        if (!Number.isFinite(grade) || grade === null || grade < 0) {
            return { ...empty, error: `La nota ${index + 1} no es válida.` };
        }

        if (!Number.isFinite(weight) || weight === null || weight <= 0) {
            return { ...empty, error: `El peso ${index + 1} debe ser mayor que cero.` };
        }

        totalWeight += weight;
        weightedSum += grade * weight;
        parsed.push({ grade, weight });
    }

    if (totalWeight <= 0) {
        return { ...empty, error: 'La suma de los pesos debe ser mayor que cero.' };
    }

    const average = weightedSum / totalWeight;

    return {
        error: null,
        average: round(average),
        totalWeight: round(totalWeight),
        rows: parsed.map((row) => ({
            grade: row.grade,
            weight: row.weight,
            normalizedWeight: round((row.weight / totalWeight) * 100),
            contribution: round((row.grade * row.weight) / totalWeight),
        })),
    };
}

export function validFlashcards(cards = []) {
    return (Array.isArray(cards) ? cards : [])
        .map((card) => ({
            question: String(card?.question ?? '').trim(),
            answer: String(card?.answer ?? '').trim(),
        }))
        .filter((card) => card.question !== '' && card.answer !== '');
}

export function shuffleArray(items = [], random = Math.random) {
    const copy = [...items];

    for (let index = copy.length - 1; index > 0; index--) {
        const next = Math.floor(random() * (index + 1));
        [copy[index], copy[next]] = [copy[next], copy[index]];
    }

    return copy;
}

export function flashcardsToText(cards = []) {
    return validFlashcards(cards)
        .map((card, index) => `${index + 1}. ${card.question}\nR: ${card.answer}`)
        .join('\n\n');
}

export function formatReadingTime(seconds) {
    if (!Number.isFinite(seconds) || seconds <= 0) {
        return '0 s';
    }

    const total = Math.max(0, Math.round(seconds));

    if (total < 60) {
        return `${total} s`;
    }

    const totalMinutes = Math.floor(total / 60);
    const remainingSeconds = total % 60;

    if (totalMinutes >= 60) {
        const hours = Math.floor(totalMinutes / 60);
        const minutes = totalMinutes % 60;
        const parts = [`${hours} h`];

        if (minutes > 0) {
            parts.push(`${minutes} min`);
        }

        if (remainingSeconds > 0) {
            parts.push(`${remainingSeconds} s`);
        }

        return parts.join(' ');
    }

    return remainingSeconds > 0
        ? `${totalMinutes} min ${remainingSeconds} s`
        : `${totalMinutes} min`;
}

export function calculateReadingTime(text, wordsPerMinute = 200) {
    const wpm = Number(wordsPerMinute);
    const empty = {
        error: null,
        words: 0,
        characters: 0,
        charactersNoSpaces: 0,
        sentences: 0,
        paragraphs: 0,
        minutes: 0,
        seconds: 0,
        formatted: '0 s',
    };

    if (!Number.isFinite(wpm) || wpm < 50 || wpm > 1000) {
        return { ...empty, error: 'La velocidad de lectura debe estar entre 50 y 1000 palabras por minuto.' };
    }

    const source = String(text ?? '');
    const trimmed = source.trim();

    if (trimmed === '') {
        return { ...empty, error: null };
    }

    const words = (trimmed.match(/[\p{L}\p{N}]+(?:['’\-][\p{L}\p{N}]+)*/gu) ?? []).length;
    const characters = [...source].length;
    const charactersNoSpaces = [...source.replace(/\s/g, '')].length;
    const sentences = source
        .split(/[.!?…]+/u)
        .map((sentence) => sentence.trim())
        .filter((sentence) => sentence !== '').length;
    const paragraphs = source
        .split(/\n\s*\n/)
        .map((paragraph) => paragraph.trim())
        .filter((paragraph) => paragraph !== '').length;
    const seconds = words === 0 ? 0 : Math.max(1, Math.ceil((words / wpm) * 60));

    return {
        error: null,
        words,
        characters,
        charactersNoSpaces,
        sentences,
        paragraphs,
        minutes: round(words / wpm),
        seconds,
        formatted: formatReadingTime(seconds),
    };
}

function formatInitials(givenName) {
    return String(givenName ?? '')
        .trim()
        .split(/\s+/)
        .filter(Boolean)
        .map((part) => part
            .split('-')
            .map((piece) => {
                const clean = piece.trim();

                return clean === '' ? '' : `${clean.charAt(0).toUpperCase()}.`;
            })
            .filter(Boolean)
            .join('-'))
        .filter(Boolean)
        .join(' ');
}

export function formatApaAuthors(rawAuthors) {
    const lines = String(rawAuthors ?? '')
        .split(/\r?\n/)
        .map((line) => line.trim())
        .filter((line) => line !== '');

    const formatted = lines.map((line) => {
        const comma = line.indexOf(',');

        if (comma === -1) {
            return line;
        }

        const surname = line.slice(0, comma).trim();
        const given = line.slice(comma + 1).trim();

        if (surname === '') {
            return line;
        }

        return given === '' ? surname : `${surname}, ${formatInitials(given)}`;
    });

    if (formatted.length === 0) {
        return '';
    }

    if (formatted.length === 1) {
        return formatted[0];
    }

    if (formatted.length === 2) {
        return `${formatted[0]}, & ${formatted[1]}`;
    }

    if (formatted.length > 20) {
        return [...formatted.slice(0, 19), '...', formatted[formatted.length - 1]].join(', ');
    }

    return `${formatted.slice(0, -1).join(', ')}, & ${formatted[formatted.length - 1]}`;
}

function cleanText(value) {
    return String(value ?? '').trim().replace(/\.+$/g, '');
}

function normalizeYear(value) {
    const text = String(value ?? '').trim();

    if (text === '' || /^s\.\s*f\.$/i.test(text)) {
        return { error: null, value: 's. f.' };
    }

    if (!/^\d{4}[a-z]?$/i.test(text)) {
        return { error: 'El año debe tener cuatro dígitos (por ejemplo, 2024).', value: null };
    }

    return { error: null, value: text };
}

function authorYearPrefix(authors, year) {
    if (authors === '') {
        return `(${year}). `;
    }

    return authors.endsWith('.') ? `${authors} (${year}). ` : `${authors}. (${year}). `;
}

export function generateApaCitation(config = {}) {
    const type = config.type ?? 'book';
    const empty = { error: null, html: '', text: '' };

    if (!['book', 'article', 'webpage'].includes(type)) {
        return { ...empty, error: 'Selecciona un tipo de referencia válido.' };
    }

    const title = cleanText(config.title);
    const authors = formatApaAuthors(config.authors);
    const year = normalizeYear(config.year);

    if (title === '') {
        return { ...empty, error: 'Escribe el título de la obra o página.' };
    }

    if (year.error) {
        return { ...empty, error: year.error };
    }

    if (type !== 'webpage' && authors === '') {
        return { ...empty, error: 'Escribe al menos un autor (Apellido, Nombre).' };
    }

    if (type === 'book') {
        const publisher = cleanText(config.publisher);
        const edition = cleanText(config.edition);
        const url = String(config.url ?? '').trim();

        if (publisher === '') {
            return { ...empty, error: 'Escribe la editorial del libro.' };
        }

        const prefix = authorYearPrefix(authors, year.value);
        const editionText = edition === '' ? '' : ` (${edition} ed.)`;
        const urlText = url === '' ? '' : ` ${url}`;

        return {
            error: null,
            html: `${escapeHtml(prefix)}<em>${escapeHtml(title)}</em>${escapeHtml(editionText)}. ${escapeHtml(publisher)}.${escapeHtml(urlText)}`,
            text: `${prefix}${title}${editionText}. ${publisher}.${urlText}`,
        };
    }

    if (type === 'article') {
        const journal = cleanText(config.journal);
        const volume = cleanText(config.volume);
        const issue = cleanText(config.issue);
        const pages = cleanText(config.pages);
        const doi = cleanText(config.doi);
        const rawUrl = String(config.url ?? '').trim();

        if (journal === '') {
            return { ...empty, error: 'Escribe el nombre de la revista o publicación.' };
        }

        let link = '';

        if (doi !== '') {
            link = /^10\./.test(doi) ? `https://doi.org/${doi}` : doi;
        } else if (rawUrl !== '') {
            link = rawUrl;
        }

        const prefix = authorYearPrefix(authors, year.value);
        const volumeHtml = volume === '' ? '' : `, <em>${escapeHtml(volume)}</em>`;
        const volumeText = volume === '' ? '' : `, ${volume}`;
        const issueHtml = issue === '' ? '' : `(${escapeHtml(issue)})`;
        const issueText = issue === '' ? '' : `(${issue})`;
        const pagesHtml = pages === '' ? '' : `, ${escapeHtml(pages)}`;
        const pagesText = pages === '' ? '' : `, ${pages}`;
        const linkHtml = link === '' ? '' : ` ${escapeHtml(link)}`;
        const linkText = link === '' ? '' : ` ${link}`;

        return {
            error: null,
            html: `${escapeHtml(prefix)}${escapeHtml(title)}. <em>${escapeHtml(journal)}</em>${volumeHtml}${issueHtml}${pagesHtml}.${linkHtml}`,
            text: `${prefix}${title}. ${journal}${volumeText}${issueText}${pagesText}.${linkText}`,
        };
    }

    const siteName = cleanText(config.siteName);
    const url = String(config.url ?? '').trim();

    if (url === '') {
        return { ...empty, error: 'Escribe la URL de la página web.' };
    }

    const siteHtml = siteName === '' ? '' : ` ${escapeHtml(siteName)}.`;
    const siteText = siteName === '' ? '' : ` ${siteName}.`;

    if (authors === '') {
        return {
            error: null,
            html: `<em>${escapeHtml(title)}</em>. (${escapeHtml(year.value)}).${siteHtml} ${escapeHtml(url)}`,
            text: `${title}. (${year.value}).${siteText} ${url}`,
        };
    }

    const prefix = authorYearPrefix(authors, year.value);

    return {
        error: null,
        html: `${escapeHtml(prefix)}<em>${escapeHtml(title)}</em>.${siteHtml} ${escapeHtml(url)}`,
        text: `${prefix}${title}.${siteText} ${url}`,
    };
}

function normalizeSearchText(value) {
    return String(value ?? '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim();
}

export function filterPeriodicElements(elements = [], query = '', category = 'all') {
    const term = normalizeSearchText(query);
    const selectedCategory = String(category ?? 'all');

    return (Array.isArray(elements) ? elements : []).filter((element) => {
        if (selectedCategory !== 'all' && element.category !== selectedCategory) {
            return false;
        }

        if (term === '') {
            return true;
        }

        return normalizeSearchText(element.name).includes(term)
            || element.symbol.toLowerCase().includes(term)
            || String(element.number) === term;
    });
}

const ROMAN_PAIRS = [
    [1000, 'M'],
    [900, 'CM'],
    [500, 'D'],
    [400, 'CD'],
    [100, 'C'],
    [90, 'XC'],
    [50, 'L'],
    [40, 'XL'],
    [10, 'X'],
    [9, 'IX'],
    [5, 'V'],
    [4, 'IV'],
    [1, 'I'],
];

export function toRoman(number) {
    const value = Number(number);

    if (!Number.isInteger(value) || value < 1 || value > 3999) {
        return null;
    }

    let remaining = value;
    let result = '';

    for (const [amount, symbol] of ROMAN_PAIRS) {
        while (remaining >= amount) {
            result += symbol;
            remaining -= amount;
        }
    }

    return result;
}

export function fromRoman(roman) {
    const normalized = String(roman ?? '').trim().toUpperCase();

    if (normalized === '' || !/^[IVXLCDM]+$/.test(normalized)) {
        return null;
    }

    const values = { I: 1, V: 5, X: 10, L: 50, C: 100, D: 500, M: 1000 };
    let total = 0;

    for (let index = 0; index < normalized.length; index++) {
        const current = values[normalized[index]];
        const next = values[normalized[index + 1]] ?? 0;
        total += next > current ? -current : current;
    }

    if (total < 1 || total > 3999 || toRoman(total) !== normalized) {
        return null;
    }

    return total;
}

export function romanFromDecimal(value) {
    if (String(value ?? '').trim() === '') {
        return { error: null, result: '' };
    }

    const parsed = parseFinanceNumber(value);
    const roman = toRoman(parsed);

    if (roman === null) {
        return { error: 'Introduce un número entero entre 1 y 3999.', result: '' };
    }

    return { error: null, result: roman };
}

export function decimalFromRoman(value) {
    if (String(value ?? '').trim() === '') {
        return { error: null, result: '' };
    }

    const number = fromRoman(value);

    if (number === null) {
        return { error: 'Introduce un número romano válido usando I, V, X, L, C, D y M.', result: '' };
    }

    return { error: null, result: String(number) };
}

export function parseScientificNotation(input) {
    const text = String(input ?? '').trim().replace(/\s+/g, ' ');

    if (text === '') {
        return { error: null, value: null };
    }

    const multiplication = text.match(
        /^([+-]?\d+(?:[.,]\d+)?)\s*(?:×|x|X|\*)\s*10\s*(?:\^|\*\*)?\s*([+-]?\d+)$/,
    );

    if (multiplication) {
        const coefficient = Number(multiplication[1].replace(',', '.'));
        const exponent = Number(multiplication[2]);
        const value = coefficient * (10 ** exponent);

        if (!Number.isFinite(value)) {
            return { error: 'El número está fuera de rango.', value: null };
        }

        return { error: null, value };
    }

    const normalized = text.replace(',', '.');

    if (!/^[+-]?(?:\d+(?:\.\d*)?|\.\d+)(?:[eE][+-]?\d+)?$/.test(normalized)) {
        return {
            error: 'Introduce un número o notación científica válida (ej. 1,23 × 10^4 o 1.23e4).',
            value: null,
        };
    }

    const value = Number(normalized);

    if (!Number.isFinite(value)) {
        return { error: 'El número está fuera de rango.', value: null };
    }

    return { error: null, value };
}

export function parseDecimalValue(input) {
    if (String(input ?? '').trim() === '') {
        return { error: null, value: null };
    }

    const financeParsed = parseFinanceNumber(input);

    if (financeParsed !== null) {
        return { error: null, value: financeParsed };
    }

    return parseScientificNotation(input);
}

function trimTrailingZeros(text) {
    if (!text.includes('.')) {
        return text;
    }

    return text.replace(/\.?0+$/, '');
}

export function formatPlainNumber(value) {
    if (!Number.isFinite(value)) {
        return '—';
    }

    if (value === 0) {
        return '0';
    }

    const absolute = Math.abs(value);

    if (absolute >= 1e21 || absolute < 1e-12) {
        return value
            .toExponential(10)
            .replace(/\.?0+e/, 'e')
            .replace('.', ',');
    }

    const decimals = Math.min(20, Math.max(10, Math.ceil(-Math.log10(absolute)) + 8));

    return formatDecimal(value, decimals);
}

export function numberToScientific(value, decimals = 4) {
    const empty = { error: null, coefficient: null, exponent: null, scientific: '', eNotation: '' };
    const number = Number(value);
    const digits = Number(decimals);

    if (!Number.isFinite(number)) {
        return { ...empty, error: 'Introduce un número válido.' };
    }

    if (!Number.isInteger(digits) || digits < 0 || digits > 10) {
        return { ...empty, error: 'Los decimales deben ser un entero entre 0 y 10.' };
    }

    if (number === 0) {
        return {
            error: null,
            coefficient: 0,
            exponent: 0,
            scientific: '0 × 10^0',
            eNotation: '0e+0',
        };
    }

    const absolute = Math.abs(number);

    if (absolute > 1e300 || absolute < 1e-300) {
        return { ...empty, error: 'El número está fuera del rango de conversión.' };
    }

    let exponent = Math.floor(Math.log10(absolute));
    const rawCoefficient = number / (10 ** exponent);
    let coefficient = Number(rawCoefficient.toFixed(digits));

    if (Math.abs(coefficient) >= 10) {
        coefficient = Number((coefficient / 10).toFixed(digits));
        exponent++;
    }

    const coefficientText = trimTrailingZeros(coefficient.toFixed(digits)).replace('.', ',');

    return {
        error: null,
        coefficient,
        exponent,
        scientific: `${coefficientText} × 10^${exponent}`,
        eNotation: `${coefficientText.replace(',', '.')}e${exponent >= 0 ? '+' : ''}${exponent}`,
    };
}

export function scientificToNumber(input) {
    const parsed = parseScientificNotation(input);

    if (parsed.error) {
        return { error: parsed.error, value: null, decimal: '' };
    }

    if (parsed.value === null) {
        return { error: null, value: null, decimal: '' };
    }

    return {
        error: null,
        value: parsed.value,
        decimal: formatPlainNumber(parsed.value),
    };
}
