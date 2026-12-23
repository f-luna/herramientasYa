import assert from 'node:assert/strict';
import test from 'node:test';
import { deflateSync } from 'node:zlib';
import { PDFDocument } from 'pdf-lib';
import {
    extractPdfPagesBytes,
    imagesToPdfBytes,
    mergePdfBytes,
    removePdfPagesBytes,
    rotatePdfPagesBytes,
    splitPdfBytes,
} from '../../resources/js/pdf-tools.js';
import {
    chunkPages,
    fitImageInBox,
    normalizeAngle,
    parsePageRanges,
    pdfOutputName,
    resolvePageSize,
} from '../../resources/js/pdf-utils.js';

async function createPdf(pageCount, pageSize = 100) {
    const document = await PDFDocument.create();

    for (let index = 0; index < pageCount; index++) {
        document.addPage([pageSize + (index * 10), pageSize]);
    }

    return document.save();
}

function crc32(bytes) {
    let crc = 0xffffffff;

    for (const byte of bytes) {
        crc ^= byte;
        for (let bit = 0; bit < 8; bit++) {
            crc = (crc >>> 1) ^ (crc & 1 ? 0xedb88320 : 0);
        }
    }

    return (crc ^ 0xffffffff) >>> 0;
}

function pngChunk(type, data) {
    const length = Buffer.alloc(4);
    length.writeUInt32BE(data.length, 0);
    const payload = Buffer.concat([Buffer.from(type, 'ascii'), data]);
    const crc = Buffer.alloc(4);
    crc.writeUInt32BE(crc32(payload), 0);

    return Buffer.concat([length, payload, crc]);
}

function createPng(width, height) {
    const header = Buffer.alloc(13);
    header.writeUInt32BE(width, 0);
    header.writeUInt32BE(height, 4);
    header[8] = 8;
    header[9] = 2;
    const raw = Buffer.alloc(((width * 3) + 1) * height);

    for (let row = 0; row < height; row++) {
        const offset = row * ((width * 3) + 1);
        raw[offset] = 0;

        for (let column = 0; column < width; column++) {
            raw[offset + 1 + (column * 3)] = 255;
        }
    }

    return Buffer.concat([
        Buffer.from([0x89, 0x50, 0x4e, 0x47, 0x0d, 0x0a, 0x1a, 0x0a]),
        pngChunk('IHDR', header),
        pngChunk('IDAT', deflateSync(raw)),
        pngChunk('IEND', Buffer.alloc(0)),
    ]);
}

test('interpreta páginas y rangos en orden', () => {
    assert.deepEqual(parsePageRanges('1, 3-5, 7-', 8), {
        pages: [0, 2, 3, 4, 6, 7],
        error: null,
    });
    assert.deepEqual(parsePageRanges('3, 1-2', 3), {
        pages: [2, 0, 1],
        error: null,
    });
});

test('rechaza rangos vacíos, inválidos y fuera de límite', () => {
    assert.equal(parsePageRanges('', 5).error, 'Indica al menos una página o rango.');
    assert.equal(parsePageRanges('abc', 5).error, 'No se pudo interpretar "abc". Usa páginas como 1, 3-5.');
    assert.equal(parsePageRanges('4-2', 5).error, 'El rango 4-2 no es válido.');
    assert.equal(parsePageRanges('7', 5).error, 'La página 7 no existe. El PDF tiene 5 páginas.');
    assert.equal(parsePageRanges('1', 1).pages.length, 1);
    assert.equal(parsePageRanges('2', 1).error, 'La página 2 no existe. El PDF tiene 1 página.');
});

test('agrupa páginas en bloques', () => {
    assert.deepEqual(chunkPages(5, 2), [[0, 1], [2, 3], [4]]);
    assert.deepEqual(chunkPages(3, 10), [[0, 1, 2]]);
    assert.deepEqual(chunkPages(0, 2), []);
});

test('normaliza ángulos y nombres de salida', () => {
    assert.equal(normalizeAngle(450), 90);
    assert.equal(normalizeAngle(-90), 270);
    assert.equal(pdfOutputName('mi document.pdf', 'unido'), 'mi document-unido.pdf');
    assert.equal(pdfOutputName('', ''), 'documento.pdf');
});

test('calcula tamaño de página y ajuste de imagen', () => {
    assert.deepEqual(resolvePageSize(400, 800, 'a4', 'auto'), {
        width: 595.28,
        height: 841.89,
    });
    assert.deepEqual(resolvePageSize(800, 400, 'a4', 'auto'), {
        width: 841.89,
        height: 595.28,
    }, 'una imagen horizontal usa A4 horizontal en modo automático');
    assert.deepEqual(resolvePageSize(800, 400, 'fit', 'auto'), { width: 800, height: 400 });
    assert.deepEqual(fitImageInBox(200, 100, 400, 400, 0), {
        x: 0,
        y: 100,
        width: 400,
        height: 200,
    });
    assert.deepEqual(fitImageInBox(0, 100, 400, 400, 0), {
        x: 0,
        y: 0,
        width: 0,
        height: 0,
    });
});

test('une varios PDF y conserva todas las páginas', async () => {
    const bytes = await mergePdfBytes([
        { bytes: await createPdf(2) },
        { bytes: await createPdf(3) },
    ]);
    const document = await PDFDocument.load(bytes);

    assert.equal(document.getPageCount(), 5);
});

test('divide un PDF por página y por bloques', async () => {
    const source = await createPdf(5);
    const singlePages = await splitPdfBytes(source, 'every');
    const chunks = await splitPdfBytes(source, 'chunks', 2);

    assert.equal(singlePages.length, 5);
    assert.deepEqual(singlePages.map((item) => [item.startPage, item.endPage]), [[1, 1], [2, 2], [3, 3], [4, 4], [5, 5]]);
    assert.equal(chunks.length, 3);
    assert.deepEqual(chunks.map((item) => [item.startPage, item.endPage]), [[1, 2], [3, 4], [5, 5]]);
    assert.equal((await PDFDocument.load(chunks[0].bytes)).getPageCount(), 2);
});

test('extrae y elimina páginas seleccionadas', async () => {
    const source = await createPdf(4);
    const extracted = await PDFDocument.load(await extractPdfPagesBytes(source, [2, 0]));
    const removed = await PDFDocument.load(await removePdfPagesBytes(source, [0, 2]));

    assert.equal(extracted.getPageCount(), 2);
    assert.equal(extracted.getPage(0).getWidth(), 120);
    assert.equal(extracted.getPage(1).getWidth(), 100);
    assert.equal(removed.getPageCount(), 2);
    assert.equal(removed.getPage(0).getWidth(), 110);
    assert.equal(removed.getPage(1).getWidth(), 130);
});

test('rota páginas seleccionadas y todas las páginas', async () => {
    const source = await createPdf(2);
    const rotated = await PDFDocument.load(await rotatePdfPagesBytes(source, [0], 90));
    const rotatedAll = await PDFDocument.load(await rotatePdfPagesBytes(source, [], 90));

    assert.equal(rotated.getPage(0).getRotation().angle, 90);
    assert.equal(rotated.getPage(1).getRotation().angle, 0);
    assert.equal(rotatedAll.getPage(0).getRotation().angle, 90);
    assert.equal(rotatedAll.getPage(1).getRotation().angle, 90);
});

test('crea un PDF desde imágenes con tamaño fijo o ajustado', async () => {
    const png = createPng(2, 1);
    const image = { bytes: png, mime: 'image/png', width: 2, height: 1 };
    const fixed = await PDFDocument.load(await imagesToPdfBytes([image], {
        pageSize: 'a4',
        orientation: 'auto',
        margin: 24,
    }));
    const fitted = await PDFDocument.load(await imagesToPdfBytes([image], {
        pageSize: 'fit',
    }));

    assert.equal(fixed.getPageCount(), 1);
    assert.deepEqual(fixed.getPage(0).getSize(), { width: 841.89, height: 595.28 });
    assert.deepEqual(fitted.getPage(0).getSize(), { width: 2, height: 1 });
});
