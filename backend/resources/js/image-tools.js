export const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
export const FAVICON_SIZES = [16, 32, 48, 64, 180, 192, 512];
const MAX_FILE_SIZE = 20 * 1024 * 1024;

export function formatFileSize(bytes) {
    if (!Number.isFinite(bytes) || bytes < 0) {
        return '—';
    }

    if (bytes < 1024) {
        return `${bytes} B`;
    }

    if (bytes < 1024 * 1024) {
        return `${(bytes / 1024).toFixed(1).replace('.', ',')} KB`;
    }

    return `${(bytes / (1024 * 1024)).toFixed(2).replace('.', ',')} MB`;
}

export function mimeExtension(mime) {
    return {
        'image/jpeg': 'jpg',
        'image/png': 'png',
        'image/webp': 'webp',
    }[mime] ?? 'png';
}

export function stripExtension(name) {
    return String(name ?? '').replace(/\.[^.]+$/, '');
}

export function outputFileName(originalName, suffix, mime) {
    const base = stripExtension(originalName) || 'imagen';
    const extra = suffix ? `-${suffix}` : '';

    return `${base}${extra}.${mimeExtension(mime)}`;
}

export function scaleValue(value, originalBase, originalTarget) {
    if (!Number.isFinite(value) || !Number.isFinite(originalBase) || originalBase <= 0) {
        return 1;
    }

    return Math.max(1, Math.round((originalTarget * value) / originalBase));
}

function clamp01(value) {
    return Math.min(1, Math.max(0, value));
}

export function normalizeSelection(start, end) {
    const x1 = clamp01(Math.min(start.x, end.x));
    const y1 = clamp01(Math.min(start.y, end.y));
    const x2 = clamp01(Math.max(start.x, end.x));
    const y2 = clamp01(Math.max(start.y, end.y));

    return {
        x: Number(x1.toFixed(6)),
        y: Number(y1.toFixed(6)),
        width: Number((x2 - x1).toFixed(6)),
        height: Number((y2 - y1).toFixed(6)),
    };
}

export function selectionToPixels(selection, width, height) {
    const sx = Math.min(width - 1, Math.max(0, Math.round(selection.x * width)));
    const sy = Math.min(height - 1, Math.max(0, Math.round(selection.y * height)));
    const sw = Math.max(1, Math.min(width - sx, Math.round(selection.width * width)));
    const sh = Math.max(1, Math.min(height - sy, Math.round(selection.height * height)));

    return { sx, sy, sw, sh };
}

export function squareCrop(width, height) {
    const size = Math.max(1, Math.min(width, height));

    return {
        sx: Math.floor((width - size) / 2),
        sy: Math.floor((height - size) / 2),
        size,
    };
}

export function buildIco(entries) {
    const count = entries.length;
    const headerSize = 6 + (16 * count);
    const totalSize = headerSize + entries.reduce((sum, entry) => sum + entry.bytes.length, 0);
    const buffer = new ArrayBuffer(totalSize);
    const view = new DataView(buffer);

    view.setUint16(0, 0, true);
    view.setUint16(2, 1, true);
    view.setUint16(4, count, true);

    let offset = headerSize;

    entries.forEach((entry, index) => {
        const directory = 6 + (index * 16);
        const dimension = entry.size >= 256 ? 0 : entry.size;

        view.setUint8(directory, dimension);
        view.setUint8(directory + 1, dimension);
        view.setUint8(directory + 2, 0);
        view.setUint8(directory + 3, 0);
        view.setUint16(directory + 4, 1, true);
        view.setUint16(directory + 6, 32, true);
        view.setUint32(directory + 8, entry.bytes.length, true);
        view.setUint32(directory + 12, offset, true);

        new Uint8Array(buffer, offset, entry.bytes.length).set(entry.bytes);
        offset += entry.bytes.length;
    });

    return new Uint8Array(buffer);
}

function readFileAsDataUrl(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(reader.result);
        reader.onerror = () => reject(new Error('No se pudo leer la imagen.'));
        reader.readAsDataURL(file);
    });
}

function loadImage(src) {
    return new Promise((resolve, reject) => {
        const image = new Image();
        image.onload = () => resolve(image);
        image.onerror = () => reject(new Error('No se pudo cargar la imagen.'));
        image.src = src;
    });
}

async function readImageFile(file) {
    if (!file || !ALLOWED_IMAGE_TYPES.includes(file.type)) {
        throw new Error('Selecciona una imagen JPG, PNG o WebP.');
    }

    if (file.size > MAX_FILE_SIZE) {
        throw new Error('La imagen supera el límite de 20 MB.');
    }

    const dataUrl = await readFileAsDataUrl(file);
    const image = await loadImage(dataUrl);

    if (!image.naturalWidth || !image.naturalHeight) {
        throw new Error('La imagen no tiene dimensiones válidas.');
    }

    return {
        image,
        dataUrl,
        width: image.naturalWidth,
        height: image.naturalHeight,
        mime: file.type,
        size: file.size,
        name: file.name || 'imagen',
    };
}

function createCanvas(width, height, fill = null) {
    const canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;

    if (fill) {
        const context = canvas.getContext('2d');
        context.fillStyle = fill;
        context.fillRect(0, 0, width, height);
    }

    return canvas;
}

function canvasToBlob(canvas, mime, quality) {
    return new Promise((resolve, reject) => {
        canvas.toBlob((blob) => {
            if (blob) {
                resolve(blob);
                return;
            }

            reject(new Error('El navegador no pudo generar la imagen en este formato.'));
        }, mime, quality);
    });
}

function downloadBlob(blob, filename) {
    const url = URL.createObjectURL(blob);
    const anchor = document.createElement('a');
    anchor.href = url;
    anchor.download = filename;
    anchor.rel = 'noopener';
    document.body.appendChild(anchor);
    anchor.click();
    anchor.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1500);
}

function revokeUrl(url) {
    if (url && url.startsWith('blob:')) {
        URL.revokeObjectURL(url);
    }
}

function loadError(error) {
    return error instanceof Error ? error.message : 'No se pudo procesar la imagen.';
}

export function imageCompressor() {
    return {
        fileName: '',
        originalSize: 0,
        width: 0,
        height: 0,
        mime: 'image/jpeg',
        quality: 0.8,
        sourceUrl: '',
        source: null,
        output: null,
        error: '',
        processing: false,

        formatSize(bytes) {
            return formatFileSize(bytes);
        },

        async loadFile(event) {
            const file = event.target.files?.[0];
            event.target.value = '';

            if (!file) {
                return;
            }

            this.error = '';
            this.output = null;
            this.processing = true;

            try {
                const loaded = await readImageFile(file);
                this.fileName = loaded.name;
                this.originalSize = loaded.size;
                this.width = loaded.width;
                this.height = loaded.height;
                this.mime = loaded.mime;
                this.sourceUrl = loaded.dataUrl;
                this.source = loaded.image;
            } catch (error) {
                this.error = loadError(error);
            } finally {
                this.processing = false;
            }
        },

        async compress() {
            if (!this.source) {
                return;
            }

            this.error = '';
            this.processing = true;

            try {
                const canvas = createCanvas(this.width, this.height);
                const context = canvas.getContext('2d');
                context.imageSmoothingQuality = 'high';
                context.drawImage(this.source, 0, 0, this.width, this.height);
                const blob = await canvasToBlob(canvas, this.mime, Number(this.quality));

                revokeUrl(this.output?.url);
                this.output = {
                    blob,
                    url: URL.createObjectURL(blob),
                    size: blob.size,
                    filename: outputFileName(this.fileName, 'comprimida', this.mime),
                };
            } catch (error) {
                this.error = loadError(error);
            } finally {
                this.processing = false;
            }
        },

        download() {
            if (this.output) {
                downloadBlob(this.output.blob, this.output.filename);
            }
        },

        reset() {
            revokeUrl(this.output?.url);
            this.fileName = '';
            this.originalSize = 0;
            this.width = 0;
            this.height = 0;
            this.sourceUrl = '';
            this.source = null;
            this.output = null;
            this.error = '';
        },
    };
}

export function imageResizer() {
    return {
        fileName: '',
        mime: 'image/jpeg',
        originalWidth: 0,
        originalHeight: 0,
        originalSize: 0,
        width: 1,
        height: 1,
        keepAspect: true,
        sourceUrl: '',
        source: null,
        output: null,
        error: '',
        processing: false,

        formatSize(bytes) {
            return formatFileSize(bytes);
        },

        async loadFile(event) {
            const file = event.target.files?.[0];
            event.target.value = '';

            if (!file) {
                return;
            }

            this.error = '';
            this.output = null;
            this.processing = true;

            try {
                const loaded = await readImageFile(file);
                this.fileName = loaded.name;
                this.mime = loaded.mime;
                this.originalWidth = loaded.width;
                this.originalHeight = loaded.height;
                this.originalSize = loaded.size;
                this.width = loaded.width;
                this.height = loaded.height;
                this.sourceUrl = loaded.dataUrl;
                this.source = loaded.image;
            } catch (error) {
                this.error = loadError(error);
            } finally {
                this.processing = false;
            }
        },

        syncFromWidth() {
            const value = Math.round(Number(this.width) || 0);

            if (this.keepAspect) {
                this.height = scaleValue(value, this.originalWidth, this.originalHeight);
            }
        },

        syncFromHeight() {
            const value = Math.round(Number(this.height) || 0);

            if (this.keepAspect) {
                this.width = scaleValue(value, this.originalHeight, this.originalWidth);
            }
        },

        async resize() {
            if (!this.source) {
                return;
            }

            const targetWidth = Math.round(Number(this.width));
            const targetHeight = Math.round(Number(this.height));

            if (!Number.isFinite(targetWidth) || !Number.isFinite(targetHeight)
                || targetWidth < 1 || targetHeight < 1 || targetWidth > 10000 || targetHeight > 10000) {
                this.error = 'Usa dimensiones entre 1 y 10000 píxeles.';

                return;
            }

            this.error = '';
            this.processing = true;

            try {
                const canvas = createCanvas(targetWidth, targetHeight, this.mime === 'image/jpeg' ? '#ffffff' : null);
                const context = canvas.getContext('2d');
                context.imageSmoothingQuality = 'high';
                context.drawImage(this.source, 0, 0, targetWidth, targetHeight);
                const blob = await canvasToBlob(canvas, this.mime, 0.92);

                revokeUrl(this.output?.url);
                this.output = {
                    blob,
                    url: URL.createObjectURL(blob),
                    size: blob.size,
                    width: targetWidth,
                    height: targetHeight,
                    filename: outputFileName(this.fileName, `${targetWidth}x${targetHeight}`, this.mime),
                };
            } catch (error) {
                this.error = loadError(error);
            } finally {
                this.processing = false;
            }
        },

        download() {
            if (this.output) {
                downloadBlob(this.output.blob, this.output.filename);
            }
        },

        reset() {
            revokeUrl(this.output?.url);
            this.fileName = '';
            this.originalWidth = 0;
            this.originalHeight = 0;
            this.originalSize = 0;
            this.width = 1;
            this.height = 1;
            this.sourceUrl = '';
            this.source = null;
            this.output = null;
            this.error = '';
        },
    };
}

export function imageConverter() {
    return {
        fileName: '',
        width: 0,
        height: 0,
        originalSize: 0,
        sourceMime: 'image/jpeg',
        targetFormat: 'image/webp',
        quality: 0.9,
        sourceUrl: '',
        source: null,
        output: null,
        error: '',
        processing: false,

        formatSize(bytes) {
            return formatFileSize(bytes);
        },

        async loadFile(event) {
            const file = event.target.files?.[0];
            event.target.value = '';

            if (!file) {
                return;
            }

            this.error = '';
            this.output = null;
            this.processing = true;

            try {
                const loaded = await readImageFile(file);
                this.fileName = loaded.name;
                this.width = loaded.width;
                this.height = loaded.height;
                this.originalSize = loaded.size;
                this.sourceMime = loaded.mime;
                this.sourceUrl = loaded.dataUrl;
                this.source = loaded.image;
            } catch (error) {
                this.error = loadError(error);
            } finally {
                this.processing = false;
            }
        },

        async convert() {
            if (!this.source) {
                return;
            }

            this.error = '';
            this.processing = true;

            try {
                const canvas = createCanvas(this.width, this.height, this.targetFormat === 'image/jpeg' ? '#ffffff' : null);
                const context = canvas.getContext('2d');
                context.drawImage(this.source, 0, 0, this.width, this.height);
                const blob = await canvasToBlob(canvas, this.targetFormat, Number(this.quality));

                revokeUrl(this.output?.url);
                this.output = {
                    blob,
                    url: URL.createObjectURL(blob),
                    size: blob.size,
                    mime: this.targetFormat,
                    filename: outputFileName(this.fileName, 'convertida', this.targetFormat),
                };
            } catch (error) {
                this.error = loadError(error);
            } finally {
                this.processing = false;
            }
        },

        download() {
            if (this.output) {
                downloadBlob(this.output.blob, this.output.filename);
            }
        },

        reset() {
            revokeUrl(this.output?.url);
            this.fileName = '';
            this.width = 0;
            this.height = 0;
            this.originalSize = 0;
            this.sourceUrl = '';
            this.source = null;
            this.output = null;
            this.error = '';
        },
    };
}

export function imageCropper() {
    return {
        fileName: '',
        width: 0,
        height: 0,
        mime: 'image/jpeg',
        sourceUrl: '',
        source: null,
        selection: { x: 0, y: 0, width: 1, height: 1 },
        dragStart: null,
        output: null,
        error: '',
        processing: false,

        formatSize(bytes) {
            return formatFileSize(bytes);
        },

        async loadFile(event) {
            const file = event.target.files?.[0];
            event.target.value = '';

            if (!file) {
                return;
            }

            this.error = '';
            this.output = null;
            this.processing = true;

            try {
                const loaded = await readImageFile(file);
                this.fileName = loaded.name;
                this.width = loaded.width;
                this.height = loaded.height;
                this.mime = loaded.mime;
                this.sourceUrl = loaded.dataUrl;
                this.source = loaded.image;
                this.selection = { x: 0, y: 0, width: 1, height: 1 };
            } catch (error) {
                this.error = loadError(error);
            } finally {
                this.processing = false;
            }
        },

        pointerPoint(event) {
            const rect = event.currentTarget.getBoundingClientRect();

            return {
                x: clamp01((event.clientX - rect.left) / rect.width),
                y: clamp01((event.clientY - rect.top) / rect.height),
            };
        },

        startCrop(event) {
            if (!this.source) {
                return;
            }

            event.preventDefault();
            event.currentTarget.setPointerCapture?.(event.pointerId);
            const point = this.pointerPoint(event);
            this.dragStart = point;
            this.selection = normalizeSelection(point, point);
        },

        moveCrop(event) {
            if (!this.dragStart) {
                return;
            }

            this.selection = normalizeSelection(this.dragStart, this.pointerPoint(event));
        },

        endCrop(event) {
            if (!this.dragStart) {
                return;
            }

            this.selection = normalizeSelection(this.dragStart, this.pointerPoint(event));
            this.dragStart = null;
            event.currentTarget.releasePointerCapture?.(event.pointerId);
        },

        selectAll() {
            this.selection = { x: 0, y: 0, width: 1, height: 1 };
        },

        async crop() {
            if (!this.source) {
                return;
            }

            const pixels = selectionToPixels(this.selection, this.width, this.height);

            if (pixels.sw < 1 || pixels.sh < 1) {
                this.error = 'Selecciona una zona de la imagen.';

                return;
            }

            this.error = '';
            this.processing = true;

            try {
                const canvas = createCanvas(pixels.sw, pixels.sh, this.mime === 'image/jpeg' ? '#ffffff' : null);
                const context = canvas.getContext('2d');
                context.drawImage(this.source, pixels.sx, pixels.sy, pixels.sw, pixels.sh, 0, 0, pixels.sw, pixels.sh);
                const blob = await canvasToBlob(canvas, this.mime, 0.92);

                revokeUrl(this.output?.url);
                this.output = {
                    blob,
                    url: URL.createObjectURL(blob),
                    size: blob.size,
                    width: pixels.sw,
                    height: pixels.sh,
                    filename: outputFileName(this.fileName, 'recortada', this.mime),
                };
            } catch (error) {
                this.error = loadError(error);
            } finally {
                this.processing = false;
            }
        },

        download() {
            if (this.output) {
                downloadBlob(this.output.blob, this.output.filename);
            }
        },

        reset() {
            revokeUrl(this.output?.url);
            this.fileName = '';
            this.width = 0;
            this.height = 0;
            this.sourceUrl = '';
            this.source = null;
            this.selection = { x: 0, y: 0, width: 1, height: 1 };
            this.dragStart = null;
            this.output = null;
            this.error = '';
        },
    };
}

export function faviconGenerator() {
    return {
        fileName: '',
        width: 0,
        height: 0,
        sourceUrl: '',
        source: null,
        outputs: [],
        icoUrl: '',
        icoBlob: null,
        error: '',
        processing: false,

        formatSize(bytes) {
            return formatFileSize(bytes);
        },

        async loadFile(event) {
            const file = event.target.files?.[0];
            event.target.value = '';

            if (!file) {
                return;
            }

            this.error = '';
            this.clearOutputs();
            this.processing = true;

            try {
                const loaded = await readImageFile(file);
                this.fileName = loaded.name;
                this.width = loaded.width;
                this.height = loaded.height;
                this.sourceUrl = loaded.dataUrl;
                this.source = loaded.image;
            } catch (error) {
                this.error = loadError(error);
            } finally {
                this.processing = false;
            }
        },

        clearOutputs() {
            this.outputs.forEach((output) => revokeUrl(output.url));
            revokeUrl(this.icoUrl);
            this.outputs = [];
            this.icoUrl = '';
            this.icoBlob = null;
        },

        async generate() {
            if (!this.source) {
                return;
            }

            this.error = '';
            this.processing = true;
            this.clearOutputs();

            try {
                const crop = squareCrop(this.width, this.height);
                const baseName = stripExtension(this.fileName) || 'favicon';
                const generated = [];

                for (const size of FAVICON_SIZES) {
                    const canvas = createCanvas(size, size);
                    const context = canvas.getContext('2d');
                    context.imageSmoothingQuality = 'high';
                    context.drawImage(
                        this.source,
                        crop.sx,
                        crop.sy,
                        crop.size,
                        crop.size,
                        0,
                        0,
                        size,
                        size,
                    );
                    const blob = await canvasToBlob(canvas, 'image/png', 1);
                    generated.push({
                        size,
                        blob,
                        url: URL.createObjectURL(blob),
                        filename: `${baseName}-${size}x${size}.png`,
                    });
                }

                const icoEntries = await Promise.all(
                    generated
                        .filter((output) => [16, 32, 48].includes(output.size))
                        .map(async (output) => ({
                            size: output.size,
                            bytes: new Uint8Array(await output.blob.arrayBuffer()),
                        })),
                );
                const icoBytes = buildIco(icoEntries);
                const icoBlob = new Blob([icoBytes], { type: 'image/x-icon' });

                this.outputs = generated;
                this.icoBlob = icoBlob;
                this.icoUrl = URL.createObjectURL(icoBlob);
            } catch (error) {
                this.error = loadError(error);
            } finally {
                this.processing = false;
            }
        },

        download(output) {
            downloadBlob(output.blob, output.filename);
        },

        downloadIco() {
            if (this.icoBlob) {
                const baseName = stripExtension(this.fileName) || 'favicon';
                downloadBlob(this.icoBlob, `${baseName}.ico`);
            }
        },

        downloadAll() {
            this.outputs.forEach((output, index) => {
                setTimeout(() => this.download(output), index * 250);
            });
        },

        reset() {
            this.clearOutputs();
            this.fileName = '';
            this.width = 0;
            this.height = 0;
            this.sourceUrl = '';
            this.source = null;
            this.error = '';
        },
    };
}
