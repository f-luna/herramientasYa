import QRCode from 'qrcode';

export const QR_SIZES = [128, 256, 384, 512, 1024];
export const QR_LEVELS = ['L', 'M', 'Q', 'H'];

export function buildQrOptions(size = 256, level = 'M') {
    const parsedSize = QR_SIZES.includes(Number(size)) ? Number(size) : 256;
    const parsedLevel = QR_LEVELS.includes(level) ? level : 'M';

    return {
        width: parsedSize,
        margin: 2,
        errorCorrectionLevel: parsedLevel,
        color: {
            dark: '#1c1917ff',
            light: '#ffffffff',
        },
    };
}

export function qrFileName(extension = 'png') {
    return `codigo-qr.${extension}`;
}

export function qrGenerator() {
    return {
        text: '',
        size: '256',
        level: 'M',
        output: '',
        error: '',
        processing: false,

        async generate() {
            this.error = '';

            if (this.text.trim() === '') {
                this.output = '';

                return;
            }

            if (this.text.length > 1000) {
                this.output = '';
                this.error = 'El texto es demasiado largo. El máximo es de 1000 caracteres.';

                return;
            }

            this.processing = true;

            try {
                this.output = await QRCode.toDataURL(this.text, buildQrOptions(this.size, this.level));
            } catch {
                this.output = '';
                this.error = 'No se pudo generar el código QR con este contenido.';
            } finally {
                this.processing = false;
            }
        },

        download() {
            if (!this.output) {
                return;
            }

            const anchor = document.createElement('a');
            anchor.href = this.output;
            anchor.download = qrFileName('png');
            anchor.click();
        },

        clear() {
            this.text = '';
            this.output = '';
            this.error = '';
        },
    };
}
