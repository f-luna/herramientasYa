const MAX_REGEX_PATTERN = 500;
const MAX_REGEX_TEXT = 50000;
const MAX_REGEX_MATCHES = 1000;

export const SQL_DIALECTS = [
    'sql',
    'postgresql',
    'mysql',
    'mariadb',
    'sqlite',
    'transactsql',
    'plsql',
    'bigquery',
    'snowflake',
    'redshift',
];

function clamp(value, min, max) {
    const number = Number(value);

    if (!Number.isFinite(number)) {
        return min;
    }

    return Math.min(max, Math.max(min, number));
}

function pad2(value) {
    return String(value).padStart(2, '0');
}

export function runRegex(pattern, flags, text) {
    const source = String(pattern ?? '');

    if (source === '') {
        return {
            ready: false,
            error: null,
            matches: [],
            highlighted: [],
            count: 0,
            truncated: false,
        };
    }

    if (source.length > MAX_REGEX_PATTERN) {
        return {
            ready: false,
            error: `La expresión regular no puede superar ${MAX_REGEX_PATTERN} caracteres.`,
            matches: [],
            highlighted: [],
            count: 0,
            truncated: false,
        };
    }

    const input = String(text ?? '');

    if (input.length > MAX_REGEX_TEXT) {
        return {
            ready: false,
            error: `El texto no puede superar ${MAX_REGEX_TEXT.toLocaleString('es-ES')} caracteres.`,
            matches: [],
            highlighted: [],
            count: 0,
            truncated: false,
        };
    }

    const rawFlags = String(flags ?? '');

    if (/[^dgimsuvy]/.test(rawFlags)) {
        return {
            ready: false,
            error: 'Las flags solo pueden ser d, g, i, m, s, u, v o y.',
            matches: [],
            highlighted: [],
            count: 0,
            truncated: false,
        };
    }

    if (new Set(rawFlags).size !== rawFlags.length) {
        return {
            ready: false,
            error: 'No repitas flags en la expresión regular.',
            matches: [],
            highlighted: [],
            count: 0,
            truncated: false,
        };
    }

    let regex;

    try {
        regex = new RegExp(source, rawFlags);
    } catch (error) {
        return {
            ready: false,
            error: `Expresión regular inválida: ${error instanceof Error ? error.message : 'revisa la sintaxis.'}`,
            matches: [],
            highlighted: [],
            count: 0,
            truncated: false,
        };
    }

    const matches = [];
    let truncated = false;

    const collect = (match) => {
        const groups = [];

        for (let index = 1; index < match.length; index++) {
            groups.push(match[index] ?? '');
        }

        const namedGroups = match.groups ? { ...match.groups } : null;

        matches.push({
            value: match[0],
            index: match.index,
            end: match.index + match[0].length,
            groups,
            namedGroups,
        });
    };

    if (rawFlags.includes('g')) {
        let match;

        while ((match = regex.exec(input)) !== null) {
            if (matches.length >= MAX_REGEX_MATCHES) {
                truncated = true;
                break;
            }

            collect(match);

            if (match[0] === '') {
                regex.lastIndex++;

                if (regex.lastIndex > input.length) {
                    break;
                }
            }
        }
    } else {
        const match = regex.exec(input);

        if (match) {
            collect(match);
        }
    }

    const highlighted = [];
    let cursor = 0;

    matches.forEach((match) => {
        if (match.value.length === 0 || match.index < cursor) {
            return;
        }

        if (match.index > cursor) {
            highlighted.push({ text: input.slice(cursor, match.index), match: false });
        }

        highlighted.push({ text: match.value, match: true });
        cursor = match.end;
    });

    if (cursor < input.length) {
        highlighted.push({ text: input.slice(cursor), match: false });
    }

    return {
        ready: true,
        error: null,
        matches,
        highlighted,
        count: matches.length,
        truncated,
    };
}

export async function formatSqlQuery(query, { dialect = 'sql', indent = '2', keywordCase = 'upper' } = {}) {
    const text = String(query ?? '').trim();

    if (text === '') {
        return { error: 'Pega una consulta SQL para formatear.', sql: '' };
    }

    if (text.length > 100000) {
        return { error: 'La consulta no puede superar 100.000 caracteres.', sql: '' };
    }

    const language = SQL_DIALECTS.includes(dialect) ? dialect : 'sql';
    const tabWidth = String(indent) === '4' ? 4 : 2;
    const selectedCase = ['upper', 'lower', 'preserve'].includes(keywordCase)
        ? keywordCase
        : 'upper';

    try {
        const { format } = await import('sql-formatter');

        return {
            error: null,
            sql: format(text, {
                language,
                tabWidth,
                keywordCase: selectedCase,
                linesBetweenQueries: 2,
            }),
        };
    } catch (error) {
        return {
            error: `No se pudo formatear el SQL: ${error instanceof Error ? error.message : 'revisa la sintaxis.'}`,
            sql: '',
        };
    }
}

export function generateUuid({ uppercase = false, hyphens = true } = {}) {
    let uuid;

    if (typeof globalThis.crypto?.randomUUID === 'function') {
        uuid = globalThis.crypto.randomUUID();
    } else {
        const bytes = new Uint8Array(16);

        if (typeof globalThis.crypto?.getRandomValues === 'function') {
            globalThis.crypto.getRandomValues(bytes);
        } else {
            for (let index = 0; index < bytes.length; index++) {
                bytes[index] = Math.floor(Math.random() * 256);
            }
        }

        bytes[6] = (bytes[6] & 0x0f) | 0x40;
        bytes[8] = (bytes[8] & 0x3f) | 0x80;
        const hex = Array.from(bytes, (byte) => byte.toString(16).padStart(2, '0')).join('');
        uuid = `${hex.slice(0, 8)}-${hex.slice(8, 12)}-${hex.slice(12, 16)}-${hex.slice(16, 20)}-${hex.slice(20)}`;
    }

    const value = hyphens ? uuid : uuid.replaceAll('-', '');

    return uppercase ? value.toUpperCase() : value.toLowerCase();
}

export function generateUuids(count = 1, options = {}) {
    const total = Math.min(100, Math.max(1, Number.parseInt(count, 10) || 1));

    return Array.from({ length: total }, () => generateUuid(options));
}

export function normalizeHex(value) {
    let hex = String(value ?? '').trim().replace(/^#/, '');

    if (/^[0-9a-fA-F]{3}$/.test(hex)) {
        hex = hex.split('').map((char) => char + char).join('');
    }

    if (!/^[0-9a-fA-F]{6}$/.test(hex)) {
        return null;
    }

    return `#${hex.toLowerCase()}`;
}

export function hexToRgb(value) {
    const hex = normalizeHex(value);

    if (!hex) {
        return null;
    }

    return {
        r: Number.parseInt(hex.slice(1, 3), 16),
        g: Number.parseInt(hex.slice(3, 5), 16),
        b: Number.parseInt(hex.slice(5, 7), 16),
    };
}

export function rgbToHex({ r = 0, g = 0, b = 0 } = {}) {
    const channels = [r, g, b].map((channel) => Math.round(clamp(channel, 0, 255)));

    return `#${channels.map((channel) => channel.toString(16).padStart(2, '0')).join('')}`;
}

export function rgbToHsl({ r = 0, g = 0, b = 0 } = {}) {
    const red = clamp(r, 0, 255) / 255;
    const green = clamp(g, 0, 255) / 255;
    const blue = clamp(b, 0, 255) / 255;
    const max = Math.max(red, green, blue);
    const min = Math.min(red, green, blue);
    const lightness = (max + min) / 2;
    let hue = 0;
    let saturation = 0;

    if (max !== min) {
        const delta = max - min;
        saturation = lightness > 0.5
            ? delta / (2 - max - min)
            : delta / (max + min);

        if (max === red) {
            hue = ((green - blue) / delta) + (green < blue ? 6 : 0);
        } else if (max === green) {
            hue = ((blue - red) / delta) + 2;
        } else {
            hue = ((red - green) / delta) + 4;
        }

        hue /= 6;
    }

    return {
        h: Math.round(hue * 360),
        s: Math.round(saturation * 100),
        l: Math.round(lightness * 100),
    };
}

export function hslToRgb({ h = 0, s = 0, l = 0 } = {}) {
    const hue = ((Number(h) % 360) + 360) % 360;
    const saturation = clamp(s, 0, 100) / 100;
    const lightness = clamp(l, 0, 100) / 100;

    if (saturation === 0) {
        const value = Math.round(lightness * 255);

        return { r: value, g: value, b: value };
    }

    const chroma = (1 - Math.abs((2 * lightness) - 1)) * saturation;
    const x = chroma * (1 - Math.abs(((hue / 60) % 2) - 1));
    const match = lightness - (chroma / 2);
    let red = 0;
    let green = 0;
    let blue = 0;

    if (hue < 60) {
        [red, green] = [chroma, x];
    } else if (hue < 120) {
        [red, green] = [x, chroma];
    } else if (hue < 180) {
        [green, blue] = [chroma, x];
    } else if (hue < 240) {
        [green, blue] = [x, chroma];
    } else if (hue < 300) {
        [red, blue] = [x, chroma];
    } else {
        [red, blue] = [chroma, x];
    }

    return {
        r: Math.round((red + match) * 255),
        g: Math.round((green + match) * 255),
        b: Math.round((blue + match) * 255),
    };
}

export function buildGradientCss({
    type = 'linear',
    angle = 135,
    shape = 'circle',
    position = 'center',
    stops = [],
} = {}) {
    const normalizedAngle = Math.round(((Number(angle) || 0) % 360 + 360) % 360);
    const normalizedShape = shape === 'ellipse' ? 'ellipse' : 'circle';
    const positions = [
        'center',
        'top',
        'bottom',
        'left',
        'right',
        'top left',
        'top right',
        'bottom left',
        'bottom right',
    ];
    const normalizedPosition = positions.includes(position) ? position : 'center';
    const list = Array.isArray(stops) && stops.length > 0
        ? stops
        : [
            { color: '#f59e0b', position: 0 },
            { color: '#ef4444', position: 100 },
        ];
    const stopList = list.map((stop) => {
        const color = normalizeHex(stop.color) ?? '#000000';
        const positionValue = Number(stop.position);

        if (!Number.isFinite(positionValue)) {
            return color;
        }

        return `${color} ${Math.round(clamp(positionValue, 0, 100))}%`;
    }).join(', ');

    if (type === 'radial') {
        return `radial-gradient(${normalizedShape} at ${normalizedPosition}, ${stopList})`;
    }

    if (type === 'conic') {
        return `conic-gradient(from ${normalizedAngle}deg at ${normalizedPosition}, ${stopList})`;
    }

    return `linear-gradient(${normalizedAngle}deg, ${stopList})`;
}

function shadowColor(color, opacity) {
    const rgb = hexToRgb(color) ?? { r: 28, g: 25, b: 23 };
    const alpha = Number((clamp(opacity, 0, 100) / 100).toFixed(2));

    return `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${alpha})`;
}

function pixelValue(value) {
    const number = Number(value);

    if (!Number.isFinite(number)) {
        return '0px';
    }

    return `${Math.round(number * 100) / 100}px`;
}

function defaultShadowLayers(layers) {
    return Array.isArray(layers) && layers.length > 0
        ? layers
        : [{ x: 0, y: 10, blur: 25, spread: 0, color: '#1c1917', opacity: 20, inset: false }];
}

export function buildBoxShadowLayer(layer = {}) {
    const inset = layer.inset ? 'inset ' : '';

    return `${inset}${pixelValue(layer.x)} ${pixelValue(layer.y)} ${pixelValue(layer.blur)} ${pixelValue(layer.spread)} ${shadowColor(layer.color, layer.opacity ?? 20)}`;
}

export function buildBoxShadowValue(layers = []) {
    return defaultShadowLayers(layers).map(buildBoxShadowLayer).join(', ');
}

export function buildBoxShadowCss(layers = []) {
    return `box-shadow: ${buildBoxShadowValue(layers)};`;
}

export function buildTextShadowLayer(layer = {}) {
    return `${pixelValue(layer.x)} ${pixelValue(layer.y)} ${pixelValue(layer.blur)} ${shadowColor(layer.color, layer.opacity ?? 20)}`;
}

export function buildTextShadowValue(layers = []) {
    return defaultShadowLayers(layers).map(buildTextShadowLayer).join(', ');
}

export function buildTextShadowCss(layers = []) {
    return `text-shadow: ${buildTextShadowValue(layers)};`;
}

export function buildBorderRadiusCss({
    topLeft = 0,
    topRight = 0,
    bottomRight = 0,
    bottomLeft = 0,
    unit = 'px',
} = {}) {
    const selectedUnit = ['px', 'rem', '%'].includes(unit) ? unit : 'px';
    const max = selectedUnit === '%' ? 50 : 999;
    const corner = (value) => `${Math.round(clamp(value, 0, max) * 100) / 100}${selectedUnit}`;

    return `border-radius: ${corner(topLeft)} ${corner(topRight)} ${corner(bottomRight)} ${corner(bottomLeft)};`;
}

export function buildBorderCss({ width = 2, style = 'solid', color = '#1c1917' } = {}) {
    const selectedStyle = ['solid', 'dashed', 'dotted', 'double', 'none'].includes(style)
        ? style
        : 'solid';
    const selectedWidth = Math.round(clamp(width, 0, 100) * 100) / 100;
    const selectedColor = normalizeHex(color) ?? '#1c1917';

    if (selectedWidth === 0 || selectedStyle === 'none') {
        return 'border: none;';
    }

    return `border: ${selectedWidth}px ${selectedStyle} ${selectedColor};`;
}

function flattenObject(value, prefix = '', result = {}) {
    Object.entries(value).forEach(([key, child]) => {
        const path = prefix === '' ? key : `${prefix}.${key}`;

        if (child !== null && typeof child === 'object' && !Array.isArray(child)) {
            flattenObject(child, path, result);
        } else {
            result[path] = child;
        }
    });

    return result;
}

function stringifyCsvValue(value) {
    if (value === null || value === undefined) {
        return '';
    }

    if (typeof value === 'object') {
        return JSON.stringify(value);
    }

    return String(value);
}

export function escapeCsvField(value, delimiter = ',') {
    const text = String(value ?? '');

    if (text.includes('"') || text.includes(delimiter) || /[\r\n]/.test(text)) {
        return `"${text.replaceAll('"', '""')}"`;
    }

    return text;
}

export function jsonToCsv(input, { delimiter = ',', flatten = true, includeHeader = true } = {}) {
    const text = String(input ?? '').trim();

    if (text === '') {
        return { error: 'Pega un JSON para convertir.', csv: '', rowCount: 0, columns: [] };
    }

    let parsed;

    try {
        parsed = JSON.parse(text);
    } catch (error) {
        return {
            error: `JSON inválido: ${error instanceof Error ? error.message : 'revisa la sintaxis.'}`,
            csv: '',
            rowCount: 0,
            columns: [],
        };
    }

    let items;

    if (Array.isArray(parsed)) {
        items = parsed;
    } else if (parsed !== null && typeof parsed === 'object') {
        items = [parsed];
    } else {
        return {
            error: 'El JSON debe ser un array de objetos o un objeto.',
            csv: '',
            rowCount: 0,
            columns: [],
        };
    }

    if (items.length === 0) {
        return { error: 'El array JSON está vacío.', csv: '', rowCount: 0, columns: [] };
    }

    const records = items.map((item) => {
        if (item === null || typeof item !== 'object' || Array.isArray(item)) {
            return null;
        }

        return flatten ? flattenObject(item) : item;
    });

    if (records.some((record) => record === null)) {
        return {
            error: 'Cada elemento del array debe ser un objeto JSON.',
            csv: '',
            rowCount: 0,
            columns: [],
        };
    }

    const columns = [];

    records.forEach((record) => {
        Object.keys(record).forEach((key) => {
            if (!columns.includes(key)) {
                columns.push(key);
            }
        });
    });

    if (columns.length === 0) {
        return { error: 'No se encontraron columnas para exportar.', csv: '', rowCount: 0, columns: [] };
    }

    const separator = typeof delimiter === 'string' && delimiter.length === 1 ? delimiter : ',';
    const lines = [];

    if (includeHeader) {
        lines.push(columns.map((column) => escapeCsvField(column, separator)).join(separator));
    }

    records.forEach((record) => {
        lines.push(columns.map((column) => {
            const value = record[column];

            if (value === null || value === undefined) {
                return '';
            }

            if (typeof value === 'object') {
                return escapeCsvField(JSON.stringify(value), separator);
            }

            return escapeCsvField(String(value), separator);
        }).join(separator));
    });

    return {
        error: null,
        csv: lines.join('\r\n'),
        rowCount: records.length,
        columns,
    };
}

export function detectCsvDelimiter(input) {
    const counts = { ',': 0, ';': 0, '\t': 0 };
    let inQuotes = false;
    const text = String(input ?? '');

    for (let index = 0; index < text.length; index++) {
        const char = text[index];

        if (char === '"') {
            if (inQuotes && text[index + 1] === '"') {
                index++;

                continue;
            }

            inQuotes = !inQuotes;

            continue;
        }

        if (!inQuotes && (char === '\n' || char === '\r')) {
            break;
        }

        if (!inQuotes && Object.hasOwn(counts, char)) {
            counts[char]++;
        }
    }

    let best = ',';

    if (counts[';'] > counts[best]) {
        best = ';';
    }

    if (counts['\t'] > counts[best]) {
        best = '\t';
    }

    return best;
}

export function parseCsv(input, delimiter = ',') {
    const text = String(input ?? '').replace(/^\uFEFF/, '');

    if (text.trim() === '') {
        return { error: 'Pega un CSV para convertir.', rows: [], delimiter: ',' };
    }

    const separator = delimiter === 'auto' ? detectCsvDelimiter(text) : delimiter;
    const rows = [];
    let row = [];
    let field = '';
    let inQuotes = false;

    for (let index = 0; index < text.length; index++) {
        const char = text[index];

        if (inQuotes) {
            if (char === '"') {
                if (text[index + 1] === '"') {
                    field += '"';
                    index++;
                } else {
                    inQuotes = false;
                }
            } else {
                field += char;
            }

            continue;
        }

        if (char === '"' && field === '') {
            inQuotes = true;

            continue;
        }

        if (char === separator) {
            row.push(field);
            field = '';

            continue;
        }

        if (char === '\r' || char === '\n') {
            if (char === '\r' && text[index + 1] === '\n') {
                index++;
            }

            row.push(field);
            field = '';

            if (!(row.length === 1 && row[0] === '')) {
                rows.push(row);
            }

            row = [];

            continue;
        }

        field += char;
    }

    if (inQuotes) {
        return { error: 'Hay comillas sin cerrar en el CSV.', rows: [], delimiter: separator };
    }

    if (field !== '' || row.length > 0) {
        row.push(field);

        if (!(row.length === 1 && row[0] === '')) {
            rows.push(row);
        }
    }

    return { error: null, rows, delimiter: separator };
}

function normalizeCsvHeaders(headers) {
    const used = new Set();

    return headers.map((header, index) => {
        const base = String(header ?? '').trim() || `columna_${index + 1}`;
        let candidate = base;
        let suffix = 2;

        while (used.has(candidate)) {
            candidate = `${base}_${suffix}`;
            suffix++;
        }

        used.add(candidate);

        return candidate;
    });
}

function inferCsvValue(raw, enabled) {
    const value = String(raw ?? '');

    if (!enabled) {
        return value;
    }

    const trimmed = value.trim();

    if (trimmed === '') {
        return '';
    }

    if (/^(true|false)$/i.test(trimmed)) {
        return trimmed.toLowerCase() === 'true';
    }

    if (/^null$/i.test(trimmed)) {
        return null;
    }

    if (/^-?(?:0|[1-9]\d*)(?:\.\d+)?$/.test(trimmed)) {
        const number = Number(trimmed);

        if (Number.isFinite(number)) {
            return number;
        }
    }

    return value;
}

export function csvToJson(input, { delimiter = 'auto', inferTypes = false } = {}) {
    const parsed = parseCsv(input, delimiter);

    if (parsed.error) {
        return { error: parsed.error, json: '', rowCount: 0, columns: [], data: [], delimiter: parsed.delimiter };
    }

    if (parsed.rows.length === 0) {
        return { error: 'El CSV no contiene filas.', json: '', rowCount: 0, columns: [], data: [], delimiter: parsed.delimiter };
    }

    const headers = normalizeCsvHeaders(parsed.rows[0]);
    const data = parsed.rows.slice(1).map((row) => {
        const record = {};

        headers.forEach((header, index) => {
            record[header] = inferCsvValue(row[index] ?? '', inferTypes);
        });

        return record;
    });

    return {
        error: null,
        data,
        json: JSON.stringify(data, null, 2),
        rowCount: data.length,
        columns: headers,
        delimiter: parsed.delimiter,
    };
}

export function formatLocalDateTimeInput(date) {
    if (!(date instanceof Date) || Number.isNaN(date.getTime())) {
        return '';
    }

    return `${date.getFullYear()}-${pad2(date.getMonth() + 1)}-${pad2(date.getDate())}T${pad2(date.getHours())}:${pad2(date.getMinutes())}`;
}

function formatLocalDateTimeReadable(date) {
    if (!(date instanceof Date) || Number.isNaN(date.getTime())) {
        return '';
    }

    return `${date.getFullYear()}-${pad2(date.getMonth() + 1)}-${pad2(date.getDate())} ${pad2(date.getHours())}:${pad2(date.getMinutes())}:${pad2(date.getSeconds())}`;
}

function formatUtcDateTimeReadable(date) {
    if (!(date instanceof Date) || Number.isNaN(date.getTime())) {
        return '';
    }

    return `${date.getUTCFullYear()}-${pad2(date.getUTCMonth() + 1)}-${pad2(date.getUTCDate())} ${pad2(date.getUTCHours())}:${pad2(date.getUTCMinutes())}:${pad2(date.getUTCSeconds())} UTC`;
}

export function parseDateTimeInput(value) {
    const text = String(value ?? '').trim();

    if (text === '') {
        return null;
    }

    const localMatch = text.match(/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})(?::(\d{2}))?$/);

    if (localMatch) {
        const year = Number(localMatch[1]);
        const month = Number(localMatch[2]);
        const day = Number(localMatch[3]);
        const hours = Number(localMatch[4]);
        const minutes = Number(localMatch[5]);
        const seconds = localMatch[6] === undefined ? 0 : Number(localMatch[6]);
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

        return date;
    }

    const timestamp = Date.parse(text);

    return Number.isFinite(timestamp) ? new Date(timestamp) : null;
}

export function unixToDate(value, unit = 'seconds') {
    const raw = String(value ?? '').trim();

    if (raw === '') {
        return { ready: false, error: null };
    }

    if (!/^-?\d+(?:\.\d+)?$/.test(raw)) {
        return { ready: false, error: 'Introduce un timestamp numérico válido.' };
    }

    const number = Number(raw);

    if (!Number.isFinite(number)) {
        return { ready: false, error: 'Introduce un timestamp numérico válido.' };
    }

    const milliseconds = unit === 'milliseconds' ? number : number * 1000;
    const date = new Date(milliseconds);

    if (Number.isNaN(date.getTime())) {
        return { ready: false, error: 'El timestamp está fuera del rango de fechas válido.' };
    }

    return {
        ready: true,
        error: null,
        milliseconds: Math.trunc(milliseconds),
        seconds: Math.floor(milliseconds / 1000),
        isoUtc: date.toISOString(),
        utcReadable: formatUtcDateTimeReadable(date),
        localReadable: formatLocalDateTimeReadable(date),
    };
}

export function dateToUnix(value) {
    const date = parseDateTimeInput(value);

    if (!date) {
        return { ready: false, error: 'Introduce una fecha y hora válida.' };
    }

    const milliseconds = date.getTime();

    return {
        ready: true,
        error: null,
        milliseconds,
        seconds: Math.floor(milliseconds / 1000),
        isoUtc: date.toISOString(),
        utcReadable: formatUtcDateTimeReadable(date),
        localReadable: formatLocalDateTimeReadable(date),
    };
}

export function escapeHtml(value) {
    return String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');
}

function textWithBreaks(value) {
    return escapeHtml(value).replace(/\r?\n/g, '<br>');
}

export function generateHtmlFragment(config = {}) {
    const template = config.template ?? 'heading';

    if (template === 'heading') {
        const level = /^h[1-6]$/.test(config.level) ? config.level : 'h2';
        const text = String(config.text ?? '').trim();

        if (text === '') {
            return { html: '', error: 'Escribe el texto del encabezado.' };
        }

        return { html: `<${level}>${escapeHtml(text)}</${level}>`, error: null };
    }

    if (template === 'paragraph') {
        const text = String(config.text ?? '').trim();

        if (text === '') {
            return { html: '', error: 'Escribe el texto del párrafo.' };
        }

        return { html: `<p>${textWithBreaks(text)}</p>`, error: null };
    }

    if (template === 'link') {
        const text = String(config.text ?? '').trim();
        const href = String(config.href ?? '').trim();

        if (text === '') {
            return { html: '', error: 'Escribe el texto del enlace.' };
        }

        if (href === '') {
            return { html: '', error: 'Escribe la URL del enlace.' };
        }

        const target = config.newTab
            ? ' target="_blank" rel="noopener noreferrer"'
            : '';

        return {
            html: `<a href="${escapeHtml(href)}"${target}>${escapeHtml(text)}</a>`,
            error: null,
        };
    }

    if (template === 'image') {
        const src = String(config.src ?? '').trim();

        if (src === '') {
            return { html: '', error: 'Escribe la URL de la imagen.' };
        }

        return {
            html: `<img src="${escapeHtml(src)}" alt="${escapeHtml(config.alt ?? '')}">`,
            error: null,
        };
    }

    if (template === 'button') {
        const text = String(config.text ?? '').trim();

        if (text === '') {
            return { html: '', error: 'Escribe el texto del botón.' };
        }

        return { html: `<button type="button">${escapeHtml(text)}</button>`, error: null };
    }

    if (template === 'card') {
        const title = String(config.cardTitle ?? '').trim();
        const text = String(config.cardText ?? '').trim();

        if (title === '') {
            return { html: '', error: 'Escribe el título de la tarjeta.' };
        }

        const paragraph = text === '' ? '' : `\n  <p>${textWithBreaks(text)}</p>`;

        return {
            html: `<article>\n  <h2>${escapeHtml(title)}</h2>${paragraph}\n</article>`,
            error: null,
        };
    }

    if (template === 'list') {
        const items = String(config.items ?? '')
            .split(/\r?\n/)
            .map((item) => item.trim())
            .filter((item) => item !== '');

        if (items.length === 0) {
            return { html: '', error: 'Escribe al menos un elemento de la lista.' };
        }

        const tag = config.ordered ? 'ol' : 'ul';
        const lines = items.map((item) => `  <li>${escapeHtml(item)}</li>`).join('\n');

        return { html: `<${tag}>\n${lines}\n</${tag}>`, error: null };
    }

    return { html: '', error: 'Selecciona una plantilla válida.' };
}

function jsonValueType(value) {
    if (value === null) {
        return 'null';
    }

    if (Array.isArray(value)) {
        return 'array';
    }

    return typeof value;
}

function isPlainObject(value) {
    return value !== null && typeof value === 'object' && !Array.isArray(value);
}

function formatJsonValue(value) {
    if (value === undefined) {
        return '';
    }

    return JSON.stringify(value, null, 2) ?? String(value);
}

function childJsonPath(path, key) {
    if (/^[A-Za-z_$][A-Za-z0-9_$]*$/.test(key)) {
        return `${path}.${key}`;
    }

    return `${path}[${JSON.stringify(key)}]`;
}

export function diffJson(before, after) {
    const rows = [];
    const counts = { added: 0, removed: 0, changed: 0 };

    const addRow = (type, path, oldValue, newValue) => {
        const added = type === 'added';
        const removed = type === 'removed';

        rows.push({
            type,
            path,
            before: added ? undefined : oldValue,
            after: removed ? undefined : newValue,
            beforeLabel: added ? '' : formatJsonValue(oldValue),
            afterLabel: removed ? '' : formatJsonValue(newValue),
        });
        counts[type]++;
    };

    const visit = (oldValue, newValue, path) => {
        if (oldValue === newValue) {
            return;
        }

        if (Array.isArray(oldValue) && Array.isArray(newValue)) {
            const max = Math.max(oldValue.length, newValue.length);

            for (let index = 0; index < max; index++) {
                const childPath = `${path}[${index}]`;

                if (index >= oldValue.length) {
                    addRow('added', childPath, undefined, newValue[index]);
                } else if (index >= newValue.length) {
                    addRow('removed', childPath, oldValue[index], undefined);
                } else {
                    visit(oldValue[index], newValue[index], childPath);
                }
            }

            return;
        }

        if (isPlainObject(oldValue) && isPlainObject(newValue)) {
            const oldKeys = Object.keys(oldValue);
            const newKeys = Object.keys(newValue);
            const seen = new Set();

            oldKeys.forEach((key) => {
                seen.add(key);
                const pathForChild = childJsonPath(path, key);

                if (Object.prototype.hasOwnProperty.call(newValue, key)) {
                    visit(oldValue[key], newValue[key], pathForChild);
                } else {
                    addRow('removed', pathForChild, oldValue[key], undefined);
                }
            });

            newKeys.forEach((key) => {
                if (!seen.has(key)) {
                    addRow('added', childJsonPath(path, key), undefined, newValue[key]);
                }
            });

            return;
        }

        if (jsonValueType(oldValue) !== jsonValueType(newValue)) {
            addRow('changed', path, oldValue, newValue);

            return;
        }

        if (oldValue !== newValue) {
            addRow('changed', path, oldValue, newValue);
        }
    };

    visit(before, after, '$');

    return {
        rows,
        counts,
        identical: rows.length === 0,
    };
}
