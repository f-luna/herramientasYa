import assert from 'node:assert/strict';
import test from 'node:test';
import {
    buildIco,
    FAVICON_SIZES,
    formatFileSize,
    mimeExtension,
    normalizeSelection,
    outputFileName,
    scaleValue,
    selectionToPixels,
    squareCrop,
    stripExtension,
} from '../../resources/js/image-tools.js';

test('formatea tamaños de archivo', () => {
    assert.equal(formatFileSize(512), '512 B');
    assert.equal(formatFileSize(1536), '1,5 KB');
    assert.equal(formatFileSize(2 * 1024 * 1024), '2,00 MB');
    assert.equal(formatFileSize(-1), '—');
});

test('resuelve extensiones y nombres de salida', () => {
    assert.equal(mimeExtension('image/jpeg'), 'jpg');
    assert.equal(mimeExtension('image/png'), 'png');
    assert.equal(mimeExtension('image/webp'), 'webp');
    assert.equal(stripExtension('foto.playa.jpg'), 'foto.playa');
    assert.equal(outputFileName('foto.png', 'comprimida', 'image/webp'), 'foto-comprimida.webp');
    assert.equal(outputFileName('', '', 'image/jpeg'), 'imagen.jpg');
});

test('calcula dimensiones proporcionales', () => {
    assert.equal(scaleValue(800, 1600, 1200), 600);
    assert.equal(scaleValue(1200, 1600, 1200), 900);
    assert.equal(scaleValue(1, 1000, 500), 1);
    assert.equal(scaleValue(0, 0, 500), 1);
});

test('normaliza la selección de recorte', () => {
    assert.deepEqual(
        normalizeSelection({ x: 0.8, y: 0.6 }, { x: 0.2, y: 0.1 }),
        { x: 0.2, y: 0.1, width: 0.6, height: 0.5 },
    );
    assert.deepEqual(
        normalizeSelection({ x: -1, y: 2 }, { x: 2, y: -1 }),
        { x: 0, y: 0, width: 1, height: 1 },
    );
});

test('convierte la selección a píxeles dentro de los límites', () => {
    assert.deepEqual(selectionToPixels({ x: 0.5, y: 0.5, width: 0.5, height: 0.5 }, 1000, 800), {
        sx: 500,
        sy: 400,
        sw: 500,
        sh: 400,
    });
    assert.deepEqual(selectionToPixels({ x: 0, y: 0, width: 0, height: 0 }, 1000, 800), {
        sx: 0,
        sy: 0,
        sw: 1,
        sh: 1,
    });
});

test('calcula el recorte cuadrado centrado para favicon', () => {
    assert.deepEqual(squareCrop(1600, 900), { sx: 350, sy: 0, size: 900 });
    assert.deepEqual(squareCrop(500, 800), { sx: 0, sy: 150, size: 500 });
    assert.deepEqual(squareCrop(32, 32), { sx: 0, sy: 0, size: 32 });
});

test('genera un archivo ICO válido con entradas PNG', () => {
    const ico = buildIco([
        { size: 16, bytes: new Uint8Array([1, 2, 3]) },
        { size: 32, bytes: new Uint8Array([4, 5]) },
    ]);

    assert.equal(ico.length, 6 + (16 * 2) + 5);
    assert.equal(ico[0], 0);
    assert.equal(ico[2], 1);
    assert.equal(ico[4], 2);
    assert.equal(ico[6], 16);
    assert.equal(ico[22], 32);
    assert.deepEqual(Array.from(ico.slice(-5)), [1, 2, 3, 4, 5]);
});

test('incluye los tamaños de favicon esperados', () => {
    assert.deepEqual(FAVICON_SIZES, [16, 32, 48, 64, 180, 192, 512]);
});
