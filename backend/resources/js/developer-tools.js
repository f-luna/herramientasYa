import {
    buildBorderCss,
    buildBorderRadiusCss,
    buildBoxShadowCss,
    buildBoxShadowValue,
    buildGradientCss,
    buildTextShadowCss,
    buildTextShadowValue,
    csvToJson as csvToJsonUtil,
    dateToUnix,
    diffJson,
    formatLocalDateTimeInput,
    formatSqlQuery,
    generateHtmlFragment,
    generateUuids,
    hexToRgb,
    hslToRgb,
    jsonToCsv as jsonToCsvUtil,
    normalizeHex,
    rgbToHex,
    rgbToHsl,
    runRegex,
    unixToDate,
} from './developer-utils.js';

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

function clampNumber(value, min, max) {
    const number = Number(value);

    if (!Number.isFinite(number)) {
        return min;
    }

    return Math.min(max, Math.max(min, number));
}

export function regexTester() {
    return {
        pattern: '',
        flags: 'g',
        text: '',

        get result() {
            return runRegex(this.pattern, this.flags, this.text);
        },

        toggleFlag(flag) {
            if (this.flags.includes(flag)) {
                this.flags = this.flags.replace(flag, '');

                return;
            }

            this.flags += flag;
        },

        loadExample() {
            this.pattern = '([A-Za-z._%+-]+)@([A-Za-z.-]+\\.[A-Za-z]{2,})';
            this.flags = 'gi';
            this.text = 'Contacto: hola@herramientasya.online\nSoporte: soporte@ejemplo.com\nOtro: admin@test.io';
        },

        clear() {
            this.pattern = '';
            this.flags = 'g';
            this.text = '';
        },
    };
}

export function sqlFormatter() {
    return {
        sql: '',
        dialect: 'sql',
        indent: '2',
        keywordCase: 'upper',
        output: '',
        error: '',
        formatting: false,
        copied: false,

        async format() {
            this.formatting = true;
            this.error = '';
            const result = await formatSqlQuery(this.sql, {
                dialect: this.dialect,
                indent: this.indent,
                keywordCase: this.keywordCase,
            });

            this.output = result.sql;
            this.error = result.error ?? '';
            this.formatting = false;
        },

        loadExample() {
            this.dialect = 'postgresql';
            this.indent = '2';
            this.keywordCase = 'upper';
            this.sql = 'select u.id, u.name, count(o.id) as orders from users u left join orders o on o.user_id = u.id where u.active = true group by u.id, u.name order by orders desc limit 10';
            this.format();
        },

        clear() {
            this.sql = '';
            this.output = '';
            this.error = '';
        },

        copy() {
            if (!this.output) {
                return;
            }

            copyText(this.output);
            this.copied = true;
            window.setTimeout(() => {
                this.copied = false;
            }, 1500);
        },
    };
}

export function uuidGenerator() {
    return {
        count: 5,
        uppercase: false,
        noHyphens: false,
        output: generateUuids(5),
        copied: '',

        generate() {
            this.output = generateUuids(this.count, {
                uppercase: this.uppercase,
                hyphens: !this.noHyphens,
            });
        },

        copy(value) {
            copyText(value);
            this.copied = value;
            window.setTimeout(() => {
                if (this.copied === value) {
                    this.copied = '';
                }
            }, 1500);
        },

        copyAll() {
            copyText(this.output.join('\n'));
            this.copied = 'all';
            window.setTimeout(() => {
                if (this.copied === 'all') {
                    this.copied = '';
                }
            }, 1500);
        },
    };
}

export function colorPicker() {
    const initial = hexToRgb('#f59e0b');
    const initialHsl = rgbToHsl(initial);

    return {
        hex: '#f59e0b',
        r: initial.r,
        g: initial.g,
        b: initial.b,
        h: initialHsl.h,
        s: initialHsl.s,
        l: initialHsl.l,
        copied: '',

        get safeHex() {
            return normalizeHex(this.hex) ?? rgbToHex({ r: this.r, g: this.g, b: this.b });
        },

        get rgbString() {
            return `rgb(${Math.round(this.r)}, ${Math.round(this.g)}, ${Math.round(this.b)})`;
        },

        get hslString() {
            return `hsl(${Math.round(this.h)}, ${Math.round(this.s)}%, ${Math.round(this.l)}%)`;
        },

        get previewStyle() {
            return `background-color: ${this.safeHex};`;
        },

        fromHex() {
            const normalized = normalizeHex(this.hex);

            if (!normalized) {
                return;
            }

            this.hex = normalized;
            const rgb = hexToRgb(normalized);
            const hsl = rgbToHsl(rgb);

            this.r = rgb.r;
            this.g = rgb.g;
            this.b = rgb.b;
            this.h = hsl.h;
            this.s = hsl.s;
            this.l = hsl.l;
        },

        fromRgb() {
            const r = Math.round(clampNumber(this.r, 0, 255));
            const g = Math.round(clampNumber(this.g, 0, 255));
            const b = Math.round(clampNumber(this.b, 0, 255));
            const hsl = rgbToHsl({ r, g, b });

            this.r = r;
            this.g = g;
            this.b = b;
            this.hex = rgbToHex({ r, g, b });
            this.h = hsl.h;
            this.s = hsl.s;
            this.l = hsl.l;
        },

        fromHsl() {
            const h = ((Math.round(Number(this.h) || 0) % 360) + 360) % 360;
            const s = Math.round(clampNumber(this.s, 0, 100));
            const l = Math.round(clampNumber(this.l, 0, 100));
            const rgb = hslToRgb({ h, s, l });

            this.h = h;
            this.s = s;
            this.l = l;
            this.r = rgb.r;
            this.g = rgb.g;
            this.b = rgb.b;
            this.hex = rgbToHex(rgb);
        },

        copy(value) {
            copyText(value);
            this.copied = value;
            window.setTimeout(() => {
                if (this.copied === value) {
                    this.copied = '';
                }
            }, 1500);
        },
    };
}

export function cssGradientGenerator() {
    let nextId = 3;

    return {
        type: 'linear',
        angle: 135,
        shape: 'circle',
        position: 'center',
        stops: [
            { id: 1, color: '#f59e0b', position: 0 },
            { id: 2, color: '#ef4444', position: 100 },
        ],
        copied: false,

        get gradientCss() {
            return buildGradientCss({
                type: this.type,
                angle: this.angle,
                shape: this.shape,
                position: this.position,
                stops: this.stops,
            });
        },

        get cssRule() {
            return `background: ${this.gradientCss};`;
        },

        get previewStyle() {
            return `background: ${this.gradientCss};`;
        },

        addStop() {
            const last = this.stops[this.stops.length - 1];
            const previous = this.stops[this.stops.length - 2] ?? last;
            const position = Math.round(
                ((Number(previous?.position) || 0) + (Number(last?.position) || 100)) / 2,
            );

            this.stops.push({
                id: nextId++,
                color: last?.color ?? '#ffffff',
                position,
            });
        },

        removeStop(index) {
            if (this.stops.length <= 2) {
                return;
            }

            this.stops.splice(index, 1);
        },

        copy() {
            copyText(this.cssRule);
            this.copied = true;
            window.setTimeout(() => {
                this.copied = false;
            }, 1500);
        },
    };
}

export function cssShadowGenerator() {
    let nextId = 2;

    return {
        mode: 'box',
        layers: [
            { id: 1, x: 0, y: 10, blur: 25, spread: -5, color: '#1c1917', opacity: 20, inset: false },
        ],
        copied: false,

        get shadowValue() {
            return this.mode === 'text'
                ? buildTextShadowValue(this.layers)
                : buildBoxShadowValue(this.layers);
        },

        get cssRule() {
            return this.mode === 'text'
                ? buildTextShadowCss(this.layers)
                : buildBoxShadowCss(this.layers);
        },

        get previewStyle() {
            return this.mode === 'text'
                ? `text-shadow: ${this.shadowValue};`
                : `box-shadow: ${this.shadowValue};`;
        },

        addLayer() {
            this.layers.push({
                id: nextId++,
                x: 0,
                y: 4,
                blur: 10,
                spread: 0,
                color: '#1c1917',
                opacity: 15,
                inset: false,
            });
        },

        removeLayer(index) {
            if (this.layers.length <= 1) {
                return;
            }

            this.layers.splice(index, 1);
        },

        copy() {
            copyText(this.cssRule);
            this.copied = true;
            window.setTimeout(() => {
                this.copied = false;
            }, 1500);
        },
    };
}

export function cssBorderGenerator() {
    return {
        topLeft: 16,
        topRight: 16,
        bottomRight: 16,
        bottomLeft: 16,
        unit: 'px',
        borderWidth: 2,
        borderStyle: 'solid',
        borderColor: '#1c1917',
        copied: false,

        get radiusCss() {
            return buildBorderRadiusCss({
                topLeft: this.topLeft,
                topRight: this.topRight,
                bottomRight: this.bottomRight,
                bottomLeft: this.bottomLeft,
                unit: this.unit,
            });
        },

        get borderCss() {
            return buildBorderCss({
                width: this.borderWidth,
                style: this.borderStyle,
                color: this.borderColor,
            });
        },

        get cssRule() {
            return `${this.borderCss}\n${this.radiusCss}`;
        },

        get previewStyle() {
            return `${this.borderCss} ${this.radiusCss}`;
        },

        copy() {
            copyText(this.cssRule);
            this.copied = true;
            window.setTimeout(() => {
                this.copied = false;
            }, 1500);
        },
    };
}

export function jsonToCsv() {
    return {
        input: '',
        delimiter: ',',
        flatten: true,
        output: '',
        error: '',
        rowCount: 0,
        copied: false,

        convert() {
            if (this.input.trim() === '') {
                this.output = '';
                this.error = '';
                this.rowCount = 0;

                return;
            }

            const result = jsonToCsvUtil(this.input, {
                delimiter: this.delimiter,
                flatten: this.flatten,
            });

            this.output = result.csv;
            this.error = result.error ?? '';
            this.rowCount = result.rowCount;
        },

        loadExample() {
            this.input = JSON.stringify([
                {
                    nombre: 'Ana',
                    edad: 30,
                    ciudad: 'Madrid',
                    intereses: ['lectura', 'viajes'],
                    direccion: { calle: 'Gran Vía', numero: 12 },
                },
                {
                    nombre: 'Luis',
                    edad: 25,
                    ciudad: 'Bogotá',
                    intereses: ['música'],
                    direccion: { calle: 'Calle 10', numero: 45 },
                },
                {
                    nombre: 'María, José',
                    edad: 35,
                    ciudad: 'Ciudad de México',
                    intereses: [],
                    direccion: { calle: 'Reforma', numero: 1 },
                },
            ], null, 2);
            this.delimiter = ',';
            this.flatten = true;
            this.convert();
        },

        clear() {
            this.input = '';
            this.output = '';
            this.error = '';
            this.rowCount = 0;
        },

        copy() {
            if (!this.output) {
                return;
            }

            copyText(this.output);
            this.copied = true;
            window.setTimeout(() => {
                this.copied = false;
            }, 1500);
        },

        download() {
            if (!this.output) {
                return;
            }

            downloadText('datos.csv', '\uFEFF' + this.output, 'text/csv;charset=utf-8');
        },
    };
}

export function csvToJson() {
    return {
        input: '',
        delimiter: 'auto',
        inferTypes: false,
        output: '',
        error: '',
        rowCount: 0,
        columns: [],
        copied: false,

        convert() {
            if (this.input.trim() === '') {
                this.output = '';
                this.error = '';
                this.rowCount = 0;
                this.columns = [];

                return;
            }

            const result = csvToJsonUtil(this.input, {
                delimiter: this.delimiter,
                inferTypes: this.inferTypes,
            });

            this.output = result.json;
            this.error = result.error ?? '';
            this.rowCount = result.rowCount;
            this.columns = result.columns;
        },

        loadExample() {
            this.input = 'nombre,edad,ciudad,activo\n"Ana, María",30,Madrid,true\nLuis,25,"Bogotá",false';
            this.delimiter = 'auto';
            this.inferTypes = true;
            this.convert();
        },

        clear() {
            this.input = '';
            this.output = '';
            this.error = '';
            this.rowCount = 0;
            this.columns = [];
        },

        copy() {
            if (!this.output) {
                return;
            }

            copyText(this.output);
            this.copied = true;
            window.setTimeout(() => {
                this.copied = false;
            }, 1500);
        },

        download() {
            if (!this.output) {
                return;
            }

            downloadText('datos.json', this.output, 'application/json;charset=utf-8');
        },
    };
}

export function timestampTester() {
    const now = new Date();

    return {
        timestamp: String(Math.floor(now.getTime() / 1000)),
        unit: 'seconds',
        dateTime: formatLocalDateTimeInput(now),

        get unixResult() {
            return unixToDate(this.timestamp, this.unit);
        },

        get dateResult() {
            return dateToUnix(this.dateTime);
        },

        setNowTimestamp() {
            const timestamp = Date.now();
            this.timestamp = String(
                this.unit === 'milliseconds' ? timestamp : Math.floor(timestamp / 1000),
            );
        },

        setNowDate() {
            this.dateTime = formatLocalDateTimeInput(new Date());
        },
    };
}

export function htmlGenerator() {
    const defaults = () => ({
        template: 'heading',
        text: 'Hola mundo',
        level: 'h2',
        href: 'https://herramientasya.online',
        newTab: false,
        src: 'https://placehold.co/600x360',
        alt: 'Imagen de ejemplo',
        cardTitle: 'Título de la tarjeta',
        cardText: 'Descripción breve de la tarjeta.',
        items: 'Primer elemento\nSegundo elemento\nTercer elemento',
        ordered: false,
    });

    return {
        ...defaults(),
        copied: false,

        get generated() {
            return generateHtmlFragment(this);
        },

        get htmlCode() {
            return this.generated.html;
        },

        get error() {
            return this.generated.error;
        },

        get previewDocument() {
            if (!this.htmlCode || this.error) {
                return '';
            }

            return `<!doctype html><html lang="es"><head><meta charset="utf-8"><style>body{font-family:system-ui,sans-serif;padding:24px;color:#1c1917;line-height:1.6}img{max-width:100%;height:auto;border-radius:12px}article{border:1px solid #e7e5e4;border-radius:16px;padding:20px;max-width:420px}button,a{font:inherit}button{padding:10px 16px;border:0;border-radius:10px;background:#1c1917;color:#fff;font-weight:600}a{color:#b45309;font-weight:600}</style></head><body>${this.htmlCode}</body></html>`;
        },

        loadExample() {
            Object.assign(this, defaults());
        },

        clear() {
            this.text = '';
            this.href = '';
            this.src = '';
            this.alt = '';
            this.cardTitle = '';
            this.cardText = '';
            this.items = '';
        },

        copy() {
            if (!this.htmlCode || this.error) {
                return;
            }

            copyText(this.htmlCode);
            this.copied = true;
            window.setTimeout(() => {
                this.copied = false;
            }, 1500);
        },

        download() {
            if (!this.htmlCode || this.error) {
                return;
            }

            downloadText('fragmento.html', this.htmlCode, 'text/html;charset=utf-8');
        },
    };
}

export function jsonDiffViewer() {
    return {
        jsonA: '',
        jsonB: '',

        get result() {
            const a = this.jsonA;
            const b = this.jsonB;

            if (a.trim() === '' && b.trim() === '') {
                return {
                    ready: false,
                    error: null,
                    identical: false,
                    rows: [],
                    counts: { added: 0, removed: 0, changed: 0 },
                };
            }

            if (a.trim() === '' || b.trim() === '') {
                return {
                    ready: false,
                    error: 'Pega ambos JSON para comparar.',
                    identical: false,
                    rows: [],
                    counts: { added: 0, removed: 0, changed: 0 },
                };
            }

            if (a.length > 100000 || b.length > 100000) {
                return {
                    ready: false,
                    error: 'Cada JSON puede tener como máximo 100.000 caracteres.',
                    identical: false,
                    rows: [],
                    counts: { added: 0, removed: 0, changed: 0 },
                };
            }

            let parsedA;
            let parsedB;

            try {
                parsedA = JSON.parse(a);
            } catch (error) {
                return {
                    ready: false,
                    error: `JSON original inválido: ${error instanceof Error ? error.message : 'revisa la sintaxis.'}`,
                    identical: false,
                    rows: [],
                    counts: { added: 0, removed: 0, changed: 0 },
                };
            }

            try {
                parsedB = JSON.parse(b);
            } catch (error) {
                return {
                    ready: false,
                    error: `JSON nuevo inválido: ${error instanceof Error ? error.message : 'revisa la sintaxis.'}`,
                    identical: false,
                    rows: [],
                    counts: { added: 0, removed: 0, changed: 0 },
                };
            }

            const diff = diffJson(parsedA, parsedB);

            return {
                ready: true,
                error: null,
                ...diff,
            };
        },

        loadExample() {
            this.jsonA = JSON.stringify({
                nombre: 'HerramientasYa',
                version: '1.0.0',
                activo: true,
                etiquetas: ['utilidades', 'gratis'],
                config: { tema: 'claro', idioma: 'es' },
            }, null, 2);
            this.jsonB = JSON.stringify({
                nombre: 'HerramientasYa',
                version: '2.0.0',
                activo: true,
                etiquetas: ['utilidades', 'gratis', 'online'],
                config: { tema: 'oscuro', idioma: 'es' },
                nuevaSeccion: true,
            }, null, 2);
        },

        swap() {
            [this.jsonA, this.jsonB] = [this.jsonB, this.jsonA];
        },

        clear() {
            this.jsonA = '';
            this.jsonB = '';
        },
    };
}
