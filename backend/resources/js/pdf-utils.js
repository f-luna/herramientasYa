export const PDF_MIME = 'application/pdf';
export const MAX_PDF_SIZE = 100 * 1024 * 1024;
export const MAX_IMAGE_FILE_SIZE = 20 * 1024 * 1024;
export const IMAGE_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
export const PDF_PAGE_SIZES = {
    a4: [595.28, 841.89],
    letter: [612, 792],
};

export function stripExtension(name) {
    return String(name ?? '').replace(/\.[^.]+$/, '');
}

export function pdfOutputName(originalName, suffix = '') {
    const base = stripExtension(originalName) || 'documento';
    const extra = suffix ? `-${suffix}` : '';

    return `${base}${extra}.pdf`;
}

export function normalizeAngle(angle) {
    const value = Number(angle) || 0;

    return ((value % 360) + 360) % 360;
}

export function parsePageRanges(input, pageCount) {
    if (!Number.isInteger(pageCount) || pageCount < 1) {
        return { pages: [], error: 'El PDF no tiene páginas válidas.' };
    }

    const tokens = String(input ?? '')
        .trim()
        .replace(/;/g, ',')
        .split(/[\s,]+/)
        .filter(Boolean);

    if (!tokens.length) {
        return { pages: [], error: 'Indica al menos una página o rango.' };
    }

    const pages = [];

    for (const token of tokens) {
        const match = token.match(/^(\d+)(?:-(\d*))?$/);

        if (!match) {
            return {
                pages: [],
                error: `No se pudo interpretar "${token}". Usa páginas como 1, 3-5.`,
            };
        }

        const start = Number(match[1]);
        const end = match[2] === undefined
            ? start
            : (match[2] === '' ? pageCount : Number(match[2]));

        if (!Number.isSafeInteger(start) || !Number.isSafeInteger(end)) {
            return { pages: [], error: `No se pudo interpretar "${token}".` };
        }

        if (start < 1 || end < 1) {
            return { pages: [], error: 'Las páginas empiezan en 1.' };
        }

        if (start > pageCount || end > pageCount) {
            const invalid = start > pageCount ? start : end;

            return {
                pages: [],
                error: `La página ${invalid} no existe. El PDF tiene ${pageCount} ${pageCount === 1 ? 'página' : 'páginas'}.`,
            };
        }

        if (start > end) {
            return { pages: [], error: `El rango ${token} no es válido.` };
        }

        for (let page = start; page <= end; page++) {
            pages.push(page - 1);
        }
    }

    return { pages, error: null };
}

export function uniquePages(pages) {
    return [...new Set(pages)];
}

export function chunkPages(pageCount, size) {
    const normalizedSize = Math.max(1, Math.floor(Number(size) || 1));
    const groups = [];

    for (let start = 0; start < pageCount; start += normalizedSize) {
        const end = Math.min(pageCount, start + normalizedSize);
        const group = [];

        for (let page = start; page < end; page++) {
            group.push(page);
        }

        groups.push(group);
    }

    return groups;
}

export function resolvePageSize(imageWidth, imageHeight, pageSize = 'a4', orientation = 'auto') {
    if (pageSize === 'fit') {
        return {
            width: Math.max(1, Number(imageWidth) || 1),
            height: Math.max(1, Number(imageHeight) || 1),
        };
    }

    const dims = PDF_PAGE_SIZES[pageSize] ?? PDF_PAGE_SIZES.a4;
    const landscape = orientation === 'landscape'
        || (orientation === 'auto' && Number(imageWidth) > Number(imageHeight));

    return landscape
        ? { width: dims[1], height: dims[0] }
        : { width: dims[0], height: dims[1] };
}

export function fitImageInBox(imageWidth, imageHeight, boxWidth, boxHeight, margin = 0) {
    const iw = Number(imageWidth);
    const ih = Number(imageHeight);
    const bw = Number(boxWidth);
    const bh = Number(boxHeight);
    const safeMargin = Math.max(0, Number(margin) || 0);

    if (!(iw > 0) || !(ih > 0) || !(bw > 0) || !(bh > 0)) {
        return { x: 0, y: 0, width: 0, height: 0 };
    }

    const availableWidth = Math.max(1, bw - (safeMargin * 2));
    const availableHeight = Math.max(1, bh - (safeMargin * 2));
    const scale = Math.min(availableWidth / iw, availableHeight / ih);
    const width = iw * scale;
    const height = ih * scale;

    return {
        x: (bw - width) / 2,
        y: (bh - height) / 2,
        width,
        height,
    };
}
