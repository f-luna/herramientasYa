import { formatFileSize } from './image-tools.js';
import {
    chunkPages,
    fitImageInBox,
    IMAGE_MIME_TYPES,
    MAX_IMAGE_FILE_SIZE,
    MAX_PDF_SIZE,
    normalizeAngle,
    parsePageRanges,
    PDF_MIME,
    pdfOutputName,
    resolvePageSize,
    stripExtension,
    uniquePages,
} from './pdf-utils.js';

const MAX_MERGE_FILES = 30;
const MAX_PDF_IMAGES = 30;
const MAX_RENDER_DIMENSION = 10000;

let pdfLibPromise;
let pdfJsPromise;
let jsZipPromise;

function loadPdfLib() {
    pdfLibPromise ??= import('pdf-lib');

    return pdfLibPromise;
}

function loadPdfJs() {
    pdfJsPromise ??= Promise.all([
        import('pdfjs-dist'),
        import('pdfjs-dist/build/pdf.worker.min.mjs?url'),
    ]).then(([pdfjs, worker]) => {
        pdfjs.GlobalWorkerOptions.workerSrc = worker.default;

        return pdfjs;
    });

    return pdfJsPromise;
}

function loadJsZip() {
    jsZipPromise ??= import('jszip').then((module) => module.default ?? module);

    return jsZipPromise;
}

async function toBytes(value) {
    if (value instanceof Uint8Array) {
        return value;
    }

    if (value instanceof ArrayBuffer) {
        return new Uint8Array(value);
    }

    if (ArrayBuffer.isView(value)) {
        return new Uint8Array(value.buffer, value.byteOffset, value.byteLength);
    }

    if (value && typeof value.arrayBuffer === 'function') {
        return new Uint8Array(await value.arrayBuffer());
    }

    throw new Error('No se pudieron leer los datos del archivo.');
}

export function pdfErrorMessage(error) {
    const message = String(error?.message ?? '');

    if (error?.name === 'EncryptedPDFError'
        || error?.name === 'PasswordException'
        || /encrypted|password/i.test(message)) {
        return 'El PDF está protegido con contraseña. Desbloquéalo antes de usar esta herramienta.';
    }

    if (error?.name === 'InvalidPDFException'
        || /invalid pdf|no pdf header|failed to parse pdf|failed to load pdf/i.test(message)) {
        return 'No se pudo leer el PDF. Revisa que el archivo sea un PDF válido.';
    }

    return message || 'No se pudo procesar el PDF.';
}

export async function readPdfPageCount(bytes) {
    const { PDFDocument } = await loadPdfLib();
    const document = await PDFDocument.load(await toBytes(bytes));

    return document.getPageCount();
}

export async function mergePdfBytes(items) {
    const { PDFDocument } = await loadPdfLib();
    const merged = await PDFDocument.create();

    for (const item of items) {
        const source = await PDFDocument.load(await toBytes(item.bytes ?? item));
        const pages = await merged.copyPages(source, source.getPageIndices());
        pages.forEach((page) => merged.addPage(page));
    }

    if (merged.getPageCount() === 0) {
        throw new Error('Los archivos seleccionados no tienen páginas.');
    }

    return merged.save();
}

export async function splitPdfBytes(bytes, mode = 'every', chunkSize = 1) {
    const { PDFDocument } = await loadPdfLib();
    const source = await PDFDocument.load(await toBytes(bytes));
    const pageCount = source.getPageCount();

    if (pageCount === 0) {
        throw new Error('El PDF no tiene páginas.');
    }

    const groups = mode === 'chunks'
        ? chunkPages(pageCount, chunkSize)
        : chunkPages(pageCount, 1);
    const results = [];

    for (const group of groups) {
        const output = await PDFDocument.create();
        const copied = await output.copyPages(source, group);
        copied.forEach((page) => output.addPage(page));

        results.push({
            bytes: await output.save(),
            startPage: group[0] + 1,
            endPage: group[group.length - 1] + 1,
        });
    }

    return results;
}

export async function extractPdfPagesBytes(bytes, pages) {
    if (!Array.isArray(pages) || pages.length === 0) {
        throw new Error('Selecciona al menos una página para extraer.');
    }

    const { PDFDocument } = await loadPdfLib();
    const source = await PDFDocument.load(await toBytes(bytes));
    const output = await PDFDocument.create();
    const copied = await output.copyPages(source, pages);
    copied.forEach((page) => output.addPage(page));

    return output.save();
}

export async function removePdfPagesBytes(bytes, pages) {
    const { PDFDocument } = await loadPdfLib();
    const source = await PDFDocument.load(await toBytes(bytes));
    const pageCount = source.getPageCount();
    const removed = new Set(pages);
    const keep = [];

    for (let page = 0; page < pageCount; page++) {
        if (!removed.has(page)) {
            keep.push(page);
        }
    }

    if (keep.length === pageCount) {
        throw new Error('Selecciona al menos una página para eliminar.');
    }

    if (keep.length === 0) {
        throw new Error('Debes conservar al menos una página del PDF.');
    }

    const output = await PDFDocument.create();
    const copied = await output.copyPages(source, keep);
    copied.forEach((page) => output.addPage(page));

    return output.save();
}

export async function rotatePdfPagesBytes(bytes, pages, angle) {
    const { degrees, PDFDocument } = await loadPdfLib();
    const document = await PDFDocument.load(await toBytes(bytes));
    const targetPages = Array.isArray(pages) && pages.length > 0
        ? pages
        : document.getPageIndices();
    const delta = normalizeAngle(angle);

    targetPages.forEach((index) => {
        const page = document.getPage(index);
        const current = page.getRotation().angle;
        page.setRotation(degrees(normalizeAngle(current + delta)));
    });

    return document.save();
}

export async function imagesToPdfBytes(images, options = {}) {
    const { PDFDocument } = await loadPdfLib();
    const { pageSize = 'a4', orientation = 'auto', margin = 24 } = options;
    const document = await PDFDocument.create();

    for (const image of images) {
        const bytes = await toBytes(image.bytes);
        const mime = image.mime;

        if (mime === 'image/jpeg') {
            const embedded = await document.embedJpg(bytes);
            const { width, height } = resolvePageSize(image.width, image.height, pageSize, orientation);
            const page = document.addPage([width, height]);
            const box = pageSize === 'fit'
                ? { x: 0, y: 0, width, height }
                : fitImageInBox(image.width, image.height, width, height, margin);
            page.drawImage(embedded, box);
        } else if (mime === 'image/png') {
            const embedded = await document.embedPng(bytes);
            const { width, height } = resolvePageSize(image.width, image.height, pageSize, orientation);
            const page = document.addPage([width, height]);
            const box = pageSize === 'fit'
                ? { x: 0, y: 0, width, height }
                : fitImageInBox(image.width, image.height, width, height, margin);
            page.drawImage(embedded, box);
        } else {
            throw new Error('Formato de imagen no compatible.');
        }
    }

    if (document.getPageCount() === 0) {
        throw new Error('Selecciona al menos una imagen.');
    }

    return document.save();
}

export async function renderPdfPages(bytes, pages, options = {}) {
    const { dpi = 150, format = 'png', onProgress } = options;
    const pdfjs = await loadPdfJs();
    const loadingTask = pdfjs.getDocument({ data: new Uint8Array(await toBytes(bytes)) });
    const pdf = await loadingTask.promise;
    const results = [];

    try {
        for (let index = 0; index < pages.length; index++) {
            const pageNumber = pages[index] + 1;
            const page = await pdf.getPage(pageNumber);
            const baseViewport = page.getViewport({ scale: 1 });
            let scale = Number(dpi) / 72;
            const projected = Math.max(baseViewport.width, baseViewport.height) * scale;

            if (projected > MAX_RENDER_DIMENSION) {
                scale *= MAX_RENDER_DIMENSION / projected;
            }

            const viewport = page.getViewport({ scale });
            const canvas = document.createElement('canvas');
            canvas.width = Math.max(1, Math.floor(viewport.width));
            canvas.height = Math.max(1, Math.floor(viewport.height));

            if (format === 'jpg') {
                const context = canvas.getContext('2d');
                context.fillStyle = '#ffffff';
                context.fillRect(0, 0, canvas.width, canvas.height);
            }

            await page.render({ canvas, viewport }).promise;

            const mime = format === 'jpg' ? 'image/jpeg' : 'image/png';
            const blob = await canvasToBlob(canvas, mime, format === 'jpg' ? 0.92 : undefined);
            results.push({ blob, pageNumber });
            page.cleanup?.();
            onProgress?.(index + 1, pages.length);
        }
    } finally {
        await pdf.destroy().catch(() => {});
    }

    return results;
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

async function readPdfFile(file) {
    const isPdf = file?.type === PDF_MIME || String(file?.name ?? '').toLowerCase().endsWith('.pdf');

    if (!file || !isPdf) {
        throw new Error('Selecciona un archivo PDF.');
    }

    if (file.size > MAX_PDF_SIZE) {
        throw new Error('El PDF supera el límite de 100 MB.');
    }

    const bytes = new Uint8Array(await file.arrayBuffer());
    const pageCount = await readPdfPageCount(bytes);

    return {
        name: file.name || 'documento.pdf',
        size: file.size,
        bytes,
        pageCount,
    };
}

async function readImageFile(file) {
    if (!file || !IMAGE_MIME_TYPES.includes(file.type)) {
        throw new Error('Selecciona una imagen JPG, PNG o WebP.');
    }

    if (file.size > MAX_IMAGE_FILE_SIZE) {
        throw new Error('La imagen supera el límite de 20 MB.');
    }

    const previewUrl = await readFileAsDataUrl(file);
    const image = await loadImage(previewUrl);

    if (!image.naturalWidth || !image.naturalHeight) {
        throw new Error('La imagen no tiene dimensiones válidas.');
    }

    let bytes;
    let mime = file.type;

    if (mime === 'image/webp') {
        const canvas = document.createElement('canvas');
        canvas.width = image.naturalWidth;
        canvas.height = image.naturalHeight;
        const context = canvas.getContext('2d');
        context.drawImage(image, 0, 0);
        const blob = await canvasToBlob(canvas, 'image/png', 1);
        bytes = new Uint8Array(await blob.arrayBuffer());
        mime = 'image/png';
    } else {
        bytes = new Uint8Array(await file.arrayBuffer());
    }

    return {
        fileName: file.name || 'imagen',
        size: file.size,
        mime,
        width: image.naturalWidth,
        height: image.naturalHeight,
        bytes,
        previewUrl,
    };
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

async function zipBlobs(files) {
    const JSZip = await loadJsZip();
    const zip = new JSZip();

    files.forEach((file) => zip.file(file.filename, file.blob));

    return zip.generateAsync({ type: 'blob' });
}

function fileError(error) {
    return error instanceof Error ? error.message : 'No se pudo procesar el archivo.';
}

export function mergePdf() {
    let nextId = 1;

    return {
        files: [],
        output: null,
        error: '',
        processing: false,

        formatSize(bytes) {
            return formatFileSize(bytes);
        },

        async addFiles(event) {
            const selected = Array.from(event.target.files ?? []);
            event.target.value = '';

            if (selected.length === 0) {
                return;
            }

            this.error = '';
            revokeUrl(this.output?.url);
            this.output = null;
            this.processing = true;

            try {
                for (const file of selected) {
                    if (this.files.length >= MAX_MERGE_FILES) {
                        this.error = `Puedes unir hasta ${MAX_MERGE_FILES} archivos PDF.`;
                        break;
                    }

                    try {
                        const info = await readPdfFile(file);
                        this.files.push({ id: nextId++, ...info });
                    } catch (error) {
                        this.error = pdfErrorMessage(error);
                    }
                }
            } finally {
                this.processing = false;
            }
        },

        move(index, delta) {
            const target = index + delta;

            if (target < 0 || target >= this.files.length) {
                return;
            }

            const copy = [...this.files];
            [copy[index], copy[target]] = [copy[target], copy[index]];
            this.files = copy;
            revokeUrl(this.output?.url);
            this.output = null;
        },

        remove(index) {
            this.files = this.files.filter((_, position) => position !== index);
            revokeUrl(this.output?.url);
            this.output = null;
        },

        async merge() {
            if (this.files.length < 2) {
                this.error = 'Selecciona al menos dos archivos PDF.';

                return;
            }

            this.error = '';
            this.processing = true;

            try {
                const bytes = await mergePdfBytes(this.files.map((file) => file.bytes));
                const blob = new Blob([bytes], { type: PDF_MIME });
                revokeUrl(this.output?.url);
                this.output = {
                    blob,
                    url: URL.createObjectURL(blob),
                    size: blob.size,
                    filename: 'documento-unido.pdf',
                    pages: this.files.reduce((total, file) => total + file.pageCount, 0),
                };
            } catch (error) {
                this.error = pdfErrorMessage(error);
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
            this.files = [];
            this.output = null;
            this.error = '';
        },
    };
}

export function splitPdf() {
    return {
        fileName: '',
        fileBytes: null,
        fileSize: 0,
        pageCount: 0,
        mode: 'every',
        chunkSize: 2,
        files: [],
        output: null,
        error: '',
        processing: false,

        formatSize(bytes) {
            return formatFileSize(bytes);
        },

        clearOutputs() {
            this.files.forEach((file) => revokeUrl(file.url));
            revokeUrl(this.output?.url);
            this.files = [];
            this.output = null;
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
                const info = await readPdfFile(file);
                this.fileName = info.name;
                this.fileBytes = info.bytes;
                this.fileSize = info.size;
                this.pageCount = info.pageCount;
                this.chunkSize = Math.min(2, info.pageCount);
            } catch (error) {
                this.error = pdfErrorMessage(error);
            } finally {
                this.processing = false;
            }
        },

        async split() {
            if (!this.fileBytes) {
                return;
            }

            if (this.mode === 'chunks') {
                const size = Math.floor(Number(this.chunkSize));

                if (!Number.isFinite(size) || size < 1) {
                    this.error = 'Define cuántas páginas tendrá cada archivo.';

                    return;
                }
            }

            this.error = '';
            this.processing = true;
            this.clearOutputs();

            try {
                const results = await splitPdfBytes(this.fileBytes, this.mode, Number(this.chunkSize) || 1);
                const base = stripExtension(this.fileName) || 'documento';
                const files = results.map((result) => {
                    const blob = new Blob([result.bytes], { type: PDF_MIME });
                    const singlePage = result.startPage === result.endPage;
                    const suffix = singlePage
                        ? `pagina-${result.startPage}`
                        : `paginas-${result.startPage}-${result.endPage}`;

                    return {
                        blob,
                        url: URL.createObjectURL(blob),
                        size: blob.size,
                        label: singlePage
                            ? `Página ${result.startPage}`
                            : `Páginas ${result.startPage} a ${result.endPage}`,
                        filename: `${base}-${suffix}.pdf`,
                    };
                });

                this.files = files;

                if (files.length > 1) {
                    const zipBlob = await zipBlobs(files);
                    this.output = {
                        blob: zipBlob,
                        url: URL.createObjectURL(zipBlob),
                        size: zipBlob.size,
                        filename: `${base}-dividido.zip`,
                        isZip: true,
                    };
                } else if (files.length === 1) {
                    this.output = {
                        ...files[0],
                        isZip: false,
                    };
                }
            } catch (error) {
                this.error = pdfErrorMessage(error);
            } finally {
                this.processing = false;
            }
        },

        downloadFile(file) {
            downloadBlob(file.blob, file.filename);
        },

        download() {
            if (this.output) {
                downloadBlob(this.output.blob, this.output.filename);
            }
        },

        reset() {
            this.clearOutputs();
            this.fileName = '';
            this.fileBytes = null;
            this.fileSize = 0;
            this.pageCount = 0;
            this.error = '';
        },
    };
}

export function rotatePdf() {
    return {
        fileName: '',
        fileBytes: null,
        fileSize: 0,
        pageCount: 0,
        angle: 90,
        pagesInput: '',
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
            revokeUrl(this.output?.url);
            this.output = null;
            this.processing = true;

            try {
                const info = await readPdfFile(file);
                this.fileName = info.name;
                this.fileBytes = info.bytes;
                this.fileSize = info.size;
                this.pageCount = info.pageCount;
                this.pagesInput = '';
            } catch (error) {
                this.error = pdfErrorMessage(error);
            } finally {
                this.processing = false;
            }
        },

        async rotate() {
            if (!this.fileBytes) {
                return;
            }

            let pages = [];

            if (this.pagesInput.trim() !== '') {
                const parsed = parsePageRanges(this.pagesInput, this.pageCount);

                if (parsed.error) {
                    this.error = parsed.error;

                    return;
                }

                pages = parsed.pages;
            }

            this.error = '';
            this.processing = true;

            try {
                const bytes = await rotatePdfPagesBytes(this.fileBytes, pages, Number(this.angle));
                const blob = new Blob([bytes], { type: PDF_MIME });
                revokeUrl(this.output?.url);
                this.output = {
                    blob,
                    url: URL.createObjectURL(blob),
                    size: blob.size,
                    filename: pdfOutputName(this.fileName, 'rotado'),
                };
            } catch (error) {
                this.error = pdfErrorMessage(error);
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
            this.fileBytes = null;
            this.fileSize = 0;
            this.pageCount = 0;
            this.pagesInput = '';
            this.output = null;
            this.error = '';
        },
    };
}

export function removePdfPages() {
    return {
        fileName: '',
        fileBytes: null,
        fileSize: 0,
        pageCount: 0,
        pagesInput: '',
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
            revokeUrl(this.output?.url);
            this.output = null;
            this.processing = true;

            try {
                const info = await readPdfFile(file);
                this.fileName = info.name;
                this.fileBytes = info.bytes;
                this.fileSize = info.size;
                this.pageCount = info.pageCount;
                this.pagesInput = '';
            } catch (error) {
                this.error = pdfErrorMessage(error);
            } finally {
                this.processing = false;
            }
        },

        async remove() {
            if (!this.fileBytes) {
                return;
            }

            const parsed = parsePageRanges(this.pagesInput, this.pageCount);

            if (parsed.error) {
                this.error = parsed.error;

                return;
            }

            const pages = uniquePages(parsed.pages);

            if (pages.length >= this.pageCount) {
                this.error = 'Debes conservar al menos una página del PDF.';

                return;
            }

            this.error = '';
            this.processing = true;

            try {
                const bytes = await removePdfPagesBytes(this.fileBytes, pages);
                const blob = new Blob([bytes], { type: PDF_MIME });
                revokeUrl(this.output?.url);
                this.output = {
                    blob,
                    url: URL.createObjectURL(blob),
                    size: blob.size,
                    filename: pdfOutputName(this.fileName, 'sin-paginas'),
                    pages: this.pageCount - pages.length,
                };
            } catch (error) {
                this.error = pdfErrorMessage(error);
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
            this.fileBytes = null;
            this.fileSize = 0;
            this.pageCount = 0;
            this.pagesInput = '';
            this.output = null;
            this.error = '';
        },
    };
}

export function extractPdfPages() {
    return {
        fileName: '',
        fileBytes: null,
        fileSize: 0,
        pageCount: 0,
        pagesInput: '',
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
            revokeUrl(this.output?.url);
            this.output = null;
            this.processing = true;

            try {
                const info = await readPdfFile(file);
                this.fileName = info.name;
                this.fileBytes = info.bytes;
                this.fileSize = info.size;
                this.pageCount = info.pageCount;
                this.pagesInput = '';
            } catch (error) {
                this.error = pdfErrorMessage(error);
            } finally {
                this.processing = false;
            }
        },

        async extract() {
            if (!this.fileBytes) {
                return;
            }

            const parsed = parsePageRanges(this.pagesInput, this.pageCount);

            if (parsed.error) {
                this.error = parsed.error;

                return;
            }

            this.error = '';
            this.processing = true;

            try {
                const bytes = await extractPdfPagesBytes(this.fileBytes, parsed.pages);
                const blob = new Blob([bytes], { type: PDF_MIME });
                revokeUrl(this.output?.url);
                this.output = {
                    blob,
                    url: URL.createObjectURL(blob),
                    size: blob.size,
                    filename: pdfOutputName(this.fileName, 'paginas-extraidas'),
                    pages: parsed.pages.length,
                };
            } catch (error) {
                this.error = pdfErrorMessage(error);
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
            this.fileBytes = null;
            this.fileSize = 0;
            this.pageCount = 0;
            this.pagesInput = '';
            this.output = null;
            this.error = '';
        },
    };
}

export function imagesToPdf() {
    let nextId = 1;

    return {
        files: [],
        pageSize: 'a4',
        orientation: 'auto',
        margin: 24,
        output: null,
        error: '',
        processing: false,

        formatSize(bytes) {
            return formatFileSize(bytes);
        },

        async addFiles(event) {
            const selected = Array.from(event.target.files ?? []);
            event.target.value = '';

            if (selected.length === 0) {
                return;
            }

            this.error = '';
            revokeUrl(this.output?.url);
            this.output = null;
            this.processing = true;

            try {
                for (const file of selected) {
                    if (this.files.length >= MAX_PDF_IMAGES) {
                        this.error = `Puedes añadir hasta ${MAX_PDF_IMAGES} imágenes.`;
                        break;
                    }

                    try {
                        const info = await readImageFile(file);
                        this.files.push({ id: nextId++, ...info });
                    } catch (error) {
                        this.error = fileError(error);
                    }
                }
            } finally {
                this.processing = false;
            }
        },

        move(index, delta) {
            const target = index + delta;

            if (target < 0 || target >= this.files.length) {
                return;
            }

            const copy = [...this.files];
            [copy[index], copy[target]] = [copy[target], copy[index]];
            this.files = copy;
            revokeUrl(this.output?.url);
            this.output = null;
        },

        remove(index) {
            const removed = this.files[index];
            this.files = this.files.filter((_, position) => position !== index);
            revokeUrl(removed?.previewUrl);
            revokeUrl(this.output?.url);
            this.output = null;
        },

        async create() {
            if (this.files.length === 0) {
                this.error = 'Selecciona al menos una imagen.';

                return;
            }

            this.error = '';
            this.processing = true;

            try {
                const bytes = await imagesToPdfBytes(this.files, {
                    pageSize: this.pageSize,
                    orientation: this.orientation,
                    margin: Number(this.margin) || 0,
                });
                const blob = new Blob([bytes], { type: PDF_MIME });
                const base = stripExtension(this.files[0].fileName) || 'documento';
                const filename = this.files.length === 1 ? `${base}.pdf` : `${base}-imagenes.pdf`;
                revokeUrl(this.output?.url);
                this.output = {
                    blob,
                    url: URL.createObjectURL(blob),
                    size: blob.size,
                    filename,
                    pages: this.files.length,
                };
            } catch (error) {
                this.error = fileError(error);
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
            this.files.forEach((file) => revokeUrl(file.previewUrl));
            revokeUrl(this.output?.url);
            this.files = [];
            this.output = null;
            this.error = '';
        },
    };
}

export function pdfToImages() {
    return {
        fileName: '',
        fileBytes: null,
        fileSize: 0,
        pageCount: 0,
        format: 'png',
        dpi: 150,
        pagesInput: '',
        files: [],
        zipOutput: null,
        error: '',
        processing: false,
        progress: '',

        formatSize(bytes) {
            return formatFileSize(bytes);
        },

        clearOutputs() {
            this.files.forEach((file) => revokeUrl(file.url));
            revokeUrl(this.zipOutput?.url);
            this.files = [];
            this.zipOutput = null;
            this.progress = '';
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
                const info = await readPdfFile(file);
                this.fileName = info.name;
                this.fileBytes = info.bytes;
                this.fileSize = info.size;
                this.pageCount = info.pageCount;
                this.pagesInput = '';
            } catch (error) {
                this.error = pdfErrorMessage(error);
            } finally {
                this.processing = false;
            }
        },

        async render() {
            if (!this.fileBytes) {
                return;
            }

            let pages;

            if (this.pagesInput.trim() === '') {
                pages = Array.from({ length: this.pageCount }, (_, index) => index);
            } else {
                const parsed = parsePageRanges(this.pagesInput, this.pageCount);

                if (parsed.error) {
                    this.error = parsed.error;

                    return;
                }

                pages = parsed.pages;
            }

            this.error = '';
            this.processing = true;
            this.clearOutputs();

            try {
                const rendered = await renderPdfPages(this.fileBytes, pages, {
                    dpi: Number(this.dpi),
                    format: this.format,
                    onProgress: (done, total) => {
                        this.progress = `Página ${done} de ${total}`;
                    },
                });
                const base = stripExtension(this.fileName) || 'documento';
                const extension = this.format === 'jpg' ? 'jpg' : 'png';
                const files = rendered.map((item) => {
                    const filename = `${base}-pagina-${item.pageNumber}.${extension}`;

                    return {
                        blob: item.blob,
                        url: URL.createObjectURL(item.blob),
                        size: item.blob.size,
                        filename,
                        pageNumber: item.pageNumber,
                    };
                });

                this.files = files;

                if (files.length > 1) {
                    const zipBlob = await zipBlobs(files);
                    this.zipOutput = {
                        blob: zipBlob,
                        url: URL.createObjectURL(zipBlob),
                        size: zipBlob.size,
                        filename: `${base}-imagenes.zip`,
                    };
                }
            } catch (error) {
                this.error = pdfErrorMessage(error);
            } finally {
                this.processing = false;
                this.progress = '';
            }
        },

        downloadFile(file) {
            downloadBlob(file.blob, file.filename);
        },

        downloadZip() {
            if (this.zipOutput) {
                downloadBlob(this.zipOutput.blob, this.zipOutput.filename);
            }
        },

        reset() {
            this.clearOutputs();
            this.fileName = '';
            this.fileBytes = null;
            this.fileSize = 0;
            this.pageCount = 0;
            this.pagesInput = '';
            this.error = '';
        },
    };
}
