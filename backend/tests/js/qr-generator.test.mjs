import assert from 'node:assert/strict';
import test from 'node:test';
import QRCode from 'qrcode';
import { buildQrOptions, QR_LEVELS, QR_SIZES, qrFileName } from '../../resources/js/qr-generator.js';

test('construye opciones válidas para el código QR', () => {
    assert.deepEqual(buildQrOptions(512, 'H'), {
        width: 512,
        margin: 2,
        errorCorrectionLevel: 'H',
        color: {
            dark: '#1c1917ff',
            light: '#ffffffff',
        },
    });

    const fallback = buildQrOptions(999, 'Z');
    assert.equal(fallback.width, 256);
    assert.equal(fallback.errorCorrectionLevel, 'M');
    assert.deepEqual(QR_SIZES, [128, 256, 384, 512, 1024]);
    assert.deepEqual(QR_LEVELS, ['L', 'M', 'Q', 'H']);
    assert.equal(qrFileName(), 'codigo-qr.png');
});

test('genera la matriz QR con la librería', () => {
    const qr = QRCode.create('https://herramientasya.online', buildQrOptions(256, 'M'));

    assert.ok(qr.modules.size > 0);
    assert.equal(qr.modules.size, qr.modules.data.length / qr.modules.size);
});
