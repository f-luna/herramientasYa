export class CalculatorError extends Error {}

const FUNCTIONS = new Set(['sin', 'cos', 'tan', 'ln', 'log', 'sqrt']);

export function tokenize(input) {
    const tokens = [];
    let index = 0;

    while (index < input.length) {
        const char = input[index];

        if (/\s/.test(char)) {
            index++;
            continue;
        }

        if (/[0-9.]/.test(char)) {
            const match = input.slice(index).match(/^(?:\d+(?:\.\d*)?|\.\d+)(?:[eE][+-]?\d+)?/);

            if (!match) {
                throw new CalculatorError('Número inválido.');
            }

            const raw = match[0];
            const numeric = Number(raw);

            if (!Number.isFinite(numeric)) {
                throw new CalculatorError('Número inválido.');
            }

            tokens.push({ type: 'number', value: numeric });
            index += raw.length;
            continue;
        }

        if (char === 'π') {
            tokens.push({ type: 'constant', value: Math.PI });
            index++;
            continue;
        }

        if (char === '√') {
            tokens.push({ type: 'function', value: 'sqrt' });
            index++;
            continue;
        }

        if (char === 'e') {
            tokens.push({ type: 'constant', value: Math.E });
            index++;
            continue;
        }

        if (/[a-zA-Z]/.test(char)) {
            const match = input.slice(index).match(/^[a-zA-Z]+/);
            const name = match[0].toLowerCase();

            if (name === 'pi') {
                tokens.push({ type: 'constant', value: Math.PI });
            } else if (FUNCTIONS.has(name)) {
                tokens.push({ type: 'function', value: name });
            } else {
                throw new CalculatorError(`Función desconocida: ${name}.`);
            }

            index += match[0].length;
            continue;
        }

        const operator = {
            '+': '+',
            '-': '-',
            '−': '-',
            '*': '*',
            '×': '*',
            '/': '/',
            '÷': '/',
            '^': '^',
        }[char];

        if (operator) {
            tokens.push({ type: 'operator', value: operator });
            index++;
            continue;
        }

        if (char === '(') {
            tokens.push({ type: 'lparen' });
            index++;
            continue;
        }

        if (char === ')') {
            tokens.push({ type: 'rparen' });
            index++;
            continue;
        }

        if (char === '!' || char === '%') {
            tokens.push({ type: 'postfix', value: char });
            index++;
            continue;
        }

        throw new CalculatorError(`Carácter no válido: ${char}.`);
    }

    return tokens;
}

function balanceParentheses(expression) {
    let open = 0;

    for (const char of expression) {
        if (char === '(') {
            open++;
        } else if (char === ')') {
            open--;

            if (open < 0) {
                throw new CalculatorError('Paréntesis desbalanceados.');
            }
        }
    }

    return expression + ')'.repeat(open);
}

function factorial(value) {
    if (!Number.isInteger(value) || value < 0) {
        throw new CalculatorError('El factorial solo admite enteros no negativos.');
    }

    if (value > 170) {
        throw new CalculatorError('Factorial demasiado grande.');
    }

    let result = 1;

    for (let i = 2; i <= value; i++) {
        result *= i;
    }

    return result;
}

class Parser {
    constructor(tokens, angleMode) {
        this.tokens = tokens;
        this.angleMode = angleMode;
        this.position = 0;
    }

    parse() {
        if (this.tokens.length === 0) {
            throw new CalculatorError('Expresión vacía.');
        }

        const value = this.parseAdditive();

        if (this.position < this.tokens.length) {
            throw new CalculatorError('Expresión inválida.');
        }

        if (!Number.isFinite(value)) {
            throw new CalculatorError('Resultado no válido.');
        }

        return value;
    }

    peek() {
        return this.tokens[this.position];
    }

    matchOperator(...operators) {
        const token = this.peek();

        if (token && token.type === 'operator' && operators.includes(token.value)) {
            this.position++;

            return token.value;
        }

        return null;
    }

    startsPrimary(token) {
        return Boolean(
            token &&
                (token.type === 'constant' ||
                    token.type === 'function' ||
                    token.type === 'lparen'),
        );
    }

    parseAdditive() {
        let value = this.parseMultiplicative();
        let operator;

        while ((operator = this.matchOperator('+', '-')) !== null) {
            const right = this.parseMultiplicative();
            value = operator === '+' ? value + right : value - right;
        }

        return value;
    }

    parseMultiplicative() {
        let value = this.parseUnary();

        while (true) {
            const token = this.peek();

            if (!token) {
                break;
            }

            if (token.type === 'operator' && (token.value === '*' || token.value === '/')) {
                this.position++;
                const right = this.parseUnary();

                if (token.value === '/') {
                    if (right === 0) {
                        throw new CalculatorError('No se puede dividir entre cero.');
                    }

                    value /= right;
                } else {
                    value *= right;
                }

                continue;
            }

            if (this.startsPrimary(token)) {
                value *= this.parseUnary();
                continue;
            }

            break;
        }

        return value;
    }

    parseUnary() {
        const operator = this.matchOperator('+', '-');

        if (operator !== null) {
            const value = this.parseUnary();

            return operator === '-' ? -value : value;
        }

        return this.parsePower();
    }

    parsePower() {
        let base = this.parsePostfix();

        if (this.matchOperator('^') !== null) {
            const exponent = this.parseUnary();
            base = base ** exponent;

            if (Number.isNaN(base)) {
                throw new CalculatorError('Potencia no válida.');
            }
        }

        return base;
    }

    parsePostfix() {
        let value = this.parsePrimary();

        while (this.peek()?.type === 'postfix') {
            const postfix = this.tokens[this.position++].value;

            if (postfix === '%') {
                value /= 100;
            } else {
                value = factorial(value);
            }
        }

        return value;
    }

    parsePrimary() {
        const token = this.tokens[this.position];

        if (!token) {
            throw new CalculatorError('Expresión incompleta.');
        }

        if (token.type === 'number' || token.type === 'constant') {
            this.position++;

            return token.value;
        }

        if (token.type === 'lparen') {
            this.position++;
            const value = this.parseAdditive();
            this.expect('rparen');

            return value;
        }

        if (token.type === 'function') {
            this.position++;
            this.expect('lparen');
            const argument = this.parseAdditive();
            this.expect('rparen');

            return this.applyFunction(token.value, argument);
        }

        throw new CalculatorError('Expresión inválida.');
    }

    expect(type) {
        const token = this.peek();

        if (!token || token.type !== type) {
            throw new CalculatorError('Paréntesis desbalanceados.');
        }

        this.position++;
    }

    toRadians(value) {
        return this.angleMode === 'DEG' ? (value * Math.PI) / 180 : value;
    }

    applyFunction(name, argument) {
        switch (name) {
            case 'sin':
                return Math.sin(this.toRadians(argument));
            case 'cos':
                return Math.cos(this.toRadians(argument));
            case 'tan': {
                const radians = this.toRadians(argument);

                if (Math.abs(Math.cos(radians)) < 1e-12) {
                    throw new CalculatorError('Tangente no definida.');
                }

                return Math.tan(radians);
            }
            case 'ln':
                if (argument <= 0) {
                    throw new CalculatorError('El logaritmo requiere un número mayor que cero.');
                }

                return Math.log(argument);
            case 'log':
                if (argument <= 0) {
                    throw new CalculatorError('El logaritmo requiere un número mayor que cero.');
                }

                return Math.log10(argument);
            case 'sqrt':
                if (argument < 0) {
                    throw new CalculatorError('La raíz cuadrada de un número negativo no es real.');
                }

                return Math.sqrt(argument);
            default:
                throw new CalculatorError('Función desconocida.');
        }
    }
}

export function evaluateExpression(expression, { angleMode = 'DEG' } = {}) {
    const trimmed = String(expression ?? '').trim();

    if (trimmed === '') {
        throw new CalculatorError('Expresión vacía.');
    }

    const tokens = tokenize(balanceParentheses(trimmed));

    return new Parser(tokens, angleMode).parse();
}

export function formatNumber(value) {
    if (!Number.isFinite(value)) {
        return '';
    }

    if (Object.is(value, -0) || Math.abs(value) < 1e-12) {
        return '0';
    }

    const absolute = Math.abs(value);

    if (absolute >= 1e15 || absolute < 1e-9) {
        return value
            .toExponential(10)
            .replace(/\.?0+e/, 'e')
            .replace('e+', 'e');
    }

    const formatted = String(Number.parseFloat(value.toPrecision(12)));

    return formatted === '-0' ? '0' : formatted;
}
