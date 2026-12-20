export function formatNumberInput(value) {
    let raw = String(value ?? '').replace(/[^\d.,-]/g, '');
    const negative = raw.startsWith('-');
    raw = raw.replace(/-/g, '');

    if (raw === '') {
        return negative ? '-' : '';
    }

    const lastComma = raw.lastIndexOf(',');
    let decimalRequested = false;

    if (lastComma === -1 && raw.endsWith('.')) {
        decimalRequested = true;
        raw = raw.slice(0, -1);
    }

    let intDigits = '';
    let decimals = null;

    if (lastComma !== -1) {
        intDigits = raw.slice(0, lastComma).replace(/\D/g, '');
        decimals = raw.slice(lastComma + 1).replace(/\D/g, '');
    } else {
        const dotCount = (raw.match(/\./g) || []).length;

        if (dotCount === 1) {
            const [before, after] = raw.split('.');
            const beforeDigits = before.replace(/\D/g, '');
            const afterDigits = after.replace(/\D/g, '');
            const isDecimal = afterDigits.length <= 2
                || afterDigits.length === 0
                || (afterDigits.length === 3 && (beforeDigits.startsWith('0') || beforeDigits === ''));

            if (isDecimal) {
                intDigits = beforeDigits;
                decimals = afterDigits;
            } else {
                intDigits = beforeDigits + afterDigits;
            }
        } else {
            intDigits = raw.replace(/\D/g, '');
        }
    }

    if (decimalRequested && decimals === null) {
        decimals = '';
    }

    if (intDigits === '' && decimals !== null) {
        intDigits = '0';
    }

    intDigits = intDigits.replace(/^0+(?=\d)/, '');

    if (intDigits === '' && decimals === null) {
        return negative ? '-' : '';
    }

    const grouped = intDigits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    return `${negative ? '-' : ''}${grouped}${decimals !== null ? `,${decimals}` : ''}`;
}

export function formatDisplayNumber(value) {
    const text = String(value ?? '');

    if (text === '' || /[eE]/.test(text)) {
        return text;
    }

    const negative = text.startsWith('-');
    const unsigned = negative ? text.slice(1) : text;
    const [intPart = '', fracPart] = unsigned.split('.');
    const digits = intPart.replace(/\D/g, '');

    if (digits === '') {
        return text;
    }

    const grouped = digits.replace(/^0+(?=\d)/, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    const decimals = fracPart !== undefined ? `,${fracPart.replace(/\D/g, '')}` : '';

    return `${negative ? '-' : ''}${grouped}${decimals}`;
}
