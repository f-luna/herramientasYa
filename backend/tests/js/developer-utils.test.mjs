import assert from 'node:assert/strict';
import test from 'node:test';
import {
    buildBorderCss,
    buildBorderRadiusCss,
    buildBoxShadowCss,
    buildBoxShadowLayer,
    buildBoxShadowValue,
    buildGradientCss,
    buildTextShadowCss,
    buildTextShadowLayer,
    csvToJson,
    dateToUnix,
    detectCsvDelimiter,
    diffJson,
    formatSqlQuery,
    generateHtmlFragment,
    generateUuid,
    generateUuids,
    hexToRgb,
    hslToRgb,
    jsonToCsv,
    normalizeHex,
    rgbToHex,
    rgbToHsl,
    runRegex,
    unixToDate,
} from '../../resources/js/developer-utils.js';

test('prueba expresiones regulares y resalta coincidencias', () => {
    const result = runRegex('(\\w+)@(\\w+\\.\\w+)', 'gi', 'Ana: ana@ejemplo.com y luis@test.com');

    assert.equal(result.ready, true);
    assert.equal(result.error, null);
    assert.equal(result.count, 2);
    assert.deepEqual(result.matches[0].groups, ['ana', 'ejemplo.com']);
    assert.equal(result.matches[1].value, 'luis@test.com');
    assert.deepEqual(
        result.highlighted.filter((segment) => segment.match).map((segment) => segment.text),
        ['ana@ejemplo.com', 'luis@test.com'],
    );

    assert.equal(runRegex('', 'g', 'texto').ready, false);
    assert.match(runRegex('(', 'g', 'texto').error, /inválida/);
    assert.match(runRegex('\\w+', 'gz', 'texto').error, /flags/i);
    assert.match(runRegex('\\w+', 'gg', 'texto').error, /repitas/i);
    assert.match(runRegex('a', 'g', 'x'.repeat(50001)).error, /50\.000/);
});

test('formatea SQL con dialecto, sangría y mayúsculas', async () => {
    const result = await formatSqlQuery(
        'select u.id, u.name from users u where u.active = true order by u.name',
        { dialect: 'postgresql', indent: '4', keywordCase: 'upper' },
    );

    assert.equal(result.error, null);
    assert.match(result.sql, /^SELECT\n {4}u\.id,/);
    assert.match(result.sql, /FROM\n {4}users u/);
    assert.match(result.sql, /ORDER BY\n {4}u\.name/);

    const lowercase = await formatSqlQuery('SELECT id FROM users', {
        dialect: 'no-existe',
        keywordCase: 'lower',
    });

    assert.equal(lowercase.error, null);
    assert.match(lowercase.sql, /^select\n/);
    assert.match((await formatSqlQuery('   ')).error, /Pega una consulta/);
});

test('genera UUID válidos con formato configurable', () => {
    const first = generateUuid();

    assert.match(first, /^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/);
    assert.notEqual(first, generateUuid());

    const uppercase = generateUuid({ uppercase: true, hyphens: false });

    assert.match(uppercase, /^[0-9A-F]{32}$/);

    const batch = generateUuids(5, { hyphens: true });

    assert.equal(batch.length, 5);
    assert.equal(new Set(batch).size, 5);
    assert.equal(generateUuids(500).length, 100);
});

test('convierte colores entre HEX, RGB y HSL', () => {
    assert.equal(normalizeHex('#FFF'), '#ffffff');
    assert.equal(normalizeHex('336699'), '#336699');
    assert.equal(normalizeHex('#12'), null);

    assert.deepEqual(hexToRgb('#ff0000'), { r: 255, g: 0, b: 0 });
    assert.equal(rgbToHex({ r: 51, g: 102, b: 153 }), '#336699');
    assert.deepEqual(rgbToHsl({ r: 51, g: 102, b: 153 }), { h: 210, s: 50, l: 40 });
    assert.deepEqual(rgbToHsl({ r: 255, g: 0, b: 0 }), { h: 0, s: 100, l: 50 });
    assert.deepEqual(rgbToHsl({ r: 255, g: 255, b: 255 }), { h: 0, s: 0, l: 100 });
    assert.deepEqual(hslToRgb({ h: 210, s: 50, l: 40 }), { r: 51, g: 102, b: 153 });
    assert.deepEqual(hslToRgb({ h: 0, s: 100, l: 50 }), { r: 255, g: 0, b: 0 });
    assert.deepEqual(hslToRgb({ h: 0, s: 0, l: 100 }), { r: 255, g: 255, b: 255 });
});

test('construye CSS de gradientes, sombras y bordes', () => {
    assert.equal(
        buildGradientCss({
            type: 'linear',
            angle: 45,
            stops: [
                { color: '#ff0000', position: 0 },
                { color: '#0000FF', position: 100 },
            ],
        }),
        'linear-gradient(45deg, #ff0000 0%, #0000ff 100%)',
    );
    assert.equal(
        buildGradientCss({
            type: 'radial',
            shape: 'ellipse',
            position: 'top left',
            stops: [
                { color: '#fff', position: 0 },
                { color: '#000', position: 100 },
            ],
        }),
        'radial-gradient(ellipse at top left, #ffffff 0%, #000000 100%)',
    );
    assert.equal(
        buildGradientCss({
            type: 'conic',
            angle: 90,
            stops: [
                { color: '#f59e0b', position: 0 },
                { color: '#ef4444', position: 100 },
            ],
        }),
        'conic-gradient(from 90deg at center, #f59e0b 0%, #ef4444 100%)',
    );

    assert.equal(
        buildBoxShadowLayer({ x: 0, y: 10, blur: 25, spread: -5, color: '#1c1917', opacity: 20 }),
        '0px 10px 25px -5px rgba(28, 25, 23, 0.2)',
    );
    assert.equal(
        buildBoxShadowLayer({ x: 0, y: 2, blur: 4, spread: 0, color: '#000000', opacity: 25, inset: true }),
        'inset 0px 2px 4px 0px rgba(0, 0, 0, 0.25)',
    );
    assert.equal(
        buildBoxShadowCss([
            { x: 0, y: 4, blur: 8, spread: 0, color: '#000000', opacity: 20 },
            { x: 0, y: 2, blur: 4, spread: 0, color: '#000000', opacity: 10 },
        ]),
        'box-shadow: 0px 4px 8px 0px rgba(0, 0, 0, 0.2), 0px 2px 4px 0px rgba(0, 0, 0, 0.1);',
    );
    assert.equal(
        buildBoxShadowValue([{ x: 1, y: 2, blur: 3, spread: 4, color: '#ffffff', opacity: 50 }]),
        '1px 2px 3px 4px rgba(255, 255, 255, 0.5)',
    );
    assert.equal(
        buildTextShadowLayer({ x: 0, y: 2, blur: 4, color: '#000000', opacity: 25 }),
        '0px 2px 4px rgba(0, 0, 0, 0.25)',
    );
    assert.equal(
        buildTextShadowCss([{ x: 1, y: 1, blur: 2, color: '#000000', opacity: 30 }]),
        'text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);',
    );

    assert.equal(
        buildBorderRadiusCss({ topLeft: 8, topRight: 16, bottomRight: 24, bottomLeft: 32 }),
        'border-radius: 8px 16px 24px 32px;',
    );
    assert.equal(
        buildBorderRadiusCss({ topLeft: 999, topRight: 999, bottomRight: 999, bottomLeft: 999, unit: '%' }),
        'border-radius: 50% 50% 50% 50%;',
    );
    assert.equal(buildBorderCss({ width: 2, style: 'dashed', color: '#336699' }), 'border: 2px dashed #336699;');
    assert.equal(buildBorderCss({ width: 0, style: 'solid', color: '#000000' }), 'border: none;');
    assert.equal(buildBorderCss({ width: 2, style: 'none', color: '#000000' }), 'border: none;');
});

test('convierte JSON a CSV con escape, columnas unidas y objetos anidados', () => {
    const input = JSON.stringify([
        {
            nombre: 'Ana',
            ciudad: 'Madrid',
            nota: 'Hola, "mundo"\nlínea 2',
            direccion: { calle: 'Gran Vía', numero: 12 },
            tags: ['a', 'b'],
        },
        {
            nombre: 'Luis',
            ciudad: 'Bogotá',
            nota: null,
            direccion: { calle: 'Calle 10', numero: 45 },
        },
    ]);

    const result = jsonToCsv(input, { delimiter: ',', flatten: true });

    assert.equal(result.error, null);
    assert.equal(result.rowCount, 2);
    assert.deepEqual(result.columns, ['nombre', 'ciudad', 'nota', 'direccion.calle', 'direccion.numero', 'tags']);
    assert.match(result.csv, /^nombre,ciudad,nota,direccion\.calle,direccion\.numero,tags\r\n/);
    assert.ok(result.csv.includes('"Hola, ""mundo""\nlínea 2"'));
    assert.ok(result.csv.includes('"[""a"",""b""]"'));

    const flatDisabled = jsonToCsv(input, { flatten: false });

    assert.deepEqual(flatDisabled.columns, ['nombre', 'ciudad', 'nota', 'direccion', 'tags']);
    assert.ok(flatDisabled.csv.includes('"{""calle"":""Gran Vía"",""numero"":12}"'));

    const single = jsonToCsv('{"a":1,"b":"dos"}');

    assert.equal(single.csv, 'a,b\r\n1,dos');

    assert.match(jsonToCsv('{malo').error, /JSON inválido/);
    assert.match(jsonToCsv('"texto"').error, /array de objetos/);
    assert.match(jsonToCsv('[]').error, /vacío/);
});

test('convierte CSV a JSON con comillas, saltos de línea y delimitador automático', () => {
    const semicolon = csvToJson('nombre;edad;ciudad\r\n"Ana; María";30;"Madrid"\r\nLuis;25;"Bogotá"', {
        delimiter: 'auto',
        inferTypes: true,
    });

    assert.equal(semicolon.error, null);
    assert.equal(semicolon.delimiter, ';');
    assert.equal(semicolon.rowCount, 2);
    assert.deepEqual(semicolon.columns, ['nombre', 'edad', 'ciudad']);
    assert.deepEqual(semicolon.data[0], { nombre: 'Ana; María', edad: 30, ciudad: 'Madrid' });
    assert.deepEqual(semicolon.data[1], { nombre: 'Luis', edad: 25, ciudad: 'Bogotá' });

    const strings = csvToJson('nombre,edad\nAna,030', { delimiter: ',', inferTypes: false });

    assert.deepEqual(strings.data[0], { nombre: 'Ana', edad: '030' });

    const multiline = csvToJson('nombre,nota\nAna,"Línea 1\nLínea 2"\nLuis,"Dijo ""hola"""');

    assert.equal(multiline.data[0].nota, 'Línea 1\nLínea 2');
    assert.equal(multiline.data[1].nota, 'Dijo "hola"');

    const headers = csvToJson('nombre,,nombre\nA,B,C');

    assert.deepEqual(headers.columns, ['nombre', 'columna_2', 'nombre_2']);

    assert.equal(detectCsvDelimiter('a\tb\tc\n1\t2\t3'), '\t');
    assert.match(csvToJson('nombre,nota\nAna,"sin cerrar').error, /comillas sin cerrar/);
    assert.match(csvToJson('   ').error, /Pega un CSV/);
});

test('convierte timestamps Unix y fechas ISO', () => {
    const fromSeconds = unixToDate('1700000000', 'seconds');

    assert.equal(fromSeconds.ready, true);
    assert.equal(fromSeconds.isoUtc, '2023-11-14T22:13:20.000Z');
    assert.equal(fromSeconds.milliseconds, 1700000000000);
    assert.equal(fromSeconds.seconds, 1700000000);
    assert.equal(fromSeconds.utcReadable, '2023-11-14 22:13:20 UTC');

    const fromMilliseconds = unixToDate('1700000000000', 'milliseconds');

    assert.equal(fromMilliseconds.isoUtc, '2023-11-14T22:13:20.000Z');

    const fromIso = dateToUnix('2023-11-14T22:13:20Z');

    assert.equal(fromIso.ready, true);
    assert.equal(fromIso.seconds, 1700000000);
    assert.equal(fromIso.milliseconds, 1700000000000);

    const localInput = '2024-01-02T03:04';
    const localResult = dateToUnix(localInput);
    const expectedLocal = new Date(2024, 0, 2, 3, 4, 0).getTime();

    assert.equal(localResult.milliseconds, expectedLocal);

    assert.match(unixToDate('abc').error, /timestamp numérico/);
    assert.match(unixToDate('999999999999999999999').error, /fuera del rango/);
    assert.equal(unixToDate('').ready, false);
    assert.match(dateToUnix('2024-02-30T10:00').error, /fecha y hora válida/);
});

test('genera fragmentos HTML escapando texto y atributos', () => {
    assert.deepEqual(
        generateHtmlFragment({ template: 'heading', level: 'h1', text: 'Hola <mundo>' }),
        { html: '<h1>Hola &lt;mundo&gt;</h1>', error: null },
    );
    assert.equal(
        generateHtmlFragment({ template: 'paragraph', text: 'Línea 1\nLínea 2' }).html,
        '<p>Línea 1<br>Línea 2</p>',
    );
    assert.equal(
        generateHtmlFragment({
            template: 'link',
            text: 'Ir & ver',
            href: 'https://example.com/?a=1&b=2',
            newTab: true,
        }).html,
        '<a href="https://example.com/?a=1&amp;b=2" target="_blank" rel="noopener noreferrer">Ir &amp; ver</a>',
    );
    assert.equal(
        generateHtmlFragment({ template: 'image', src: 'foto.jpg', alt: 'Foto "principal"' }).html,
        '<img src="foto.jpg" alt="Foto &quot;principal&quot;">',
    );
    assert.equal(
        generateHtmlFragment({ template: 'button', text: 'Enviar' }).html,
        '<button type="button">Enviar</button>',
    );
    assert.equal(
        generateHtmlFragment({ template: 'card', cardTitle: 'Título', cardText: 'Texto\nnuevo' }).html,
        '<article>\n  <h2>Título</h2>\n  <p>Texto<br>nuevo</p>\n</article>',
    );
    assert.equal(
        generateHtmlFragment({ template: 'list', items: 'Uno\nDos' }).html,
        '<ul>\n  <li>Uno</li>\n  <li>Dos</li>\n</ul>',
    );
    assert.equal(
        generateHtmlFragment({ template: 'list', items: 'Uno\nDos', ordered: true }).html,
        '<ol>\n  <li>Uno</li>\n  <li>Dos</li>\n</ol>',
    );
    assert.match(generateHtmlFragment({ template: 'link', text: 'Ir' }).error, /URL/);
    assert.match(generateHtmlFragment({ template: 'heading', text: '' }).error, /texto/);
});

test('compara estructuras JSON por rutas y tipos de cambio', () => {
    const result = diffJson(
        {
            nombre: 'HerramientasYa',
            version: 1,
            activo: true,
            tags: ['a', 'b'],
            config: { tema: 'claro', idioma: 'es' },
        },
        {
            nombre: 'HerramientasYa',
            version: 2,
            activo: true,
            tags: ['a', 'b', 'c'],
            config: { tema: 'oscuro', idioma: 'es' },
            extra: true,
        },
    );

    assert.equal(result.identical, false);
    assert.deepEqual(result.counts, { added: 2, removed: 0, changed: 2 });
    assert.deepEqual(
        result.rows.map((row) => [row.type, row.path]),
        [
            ['changed', '$.version'],
            ['added', '$.tags[2]'],
            ['changed', '$.config.tema'],
            ['added', '$.extra'],
        ],
    );
    assert.equal(result.rows[0].beforeLabel, '1');
    assert.equal(result.rows[0].afterLabel, '2');
    assert.equal(result.rows[1].afterLabel, '"c"');
    assert.equal(result.rows[3].afterLabel, 'true');

    const removed = diffJson({ 'raro-key': 1 }, {});

    assert.equal(removed.rows[0].type, 'removed');
    assert.equal(removed.rows[0].path, '$["raro-key"]');

    const identical = diffJson({ a: [1, 2] }, { a: [1, 2] });

    assert.equal(identical.identical, true);
    assert.equal(identical.rows.length, 0);
});
