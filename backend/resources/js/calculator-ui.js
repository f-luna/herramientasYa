import { evaluateExpression, formatNumber } from './calculator.js';
import { formatDisplayNumber } from './number-input.js';

const endsWithValue = (expression) => /(?:\d|\)|π|e|\.|!|%)$/.test(expression);

function prettify(expression) {
    return expression.replaceAll('*', '×').replaceAll('/', '÷').replaceAll('-', '−');
}

function reset(calculator) {
    calculator.expression = '';
    calculator.result = '';
    calculator.error = '';
    calculator.justEvaluated = false;
}

function prepare(calculator, keepResult = false) {
    if (calculator.error) {
        reset(calculator);
    }

    if (calculator.justEvaluated) {
        calculator.expression = keepResult ? calculator.result : '';
        calculator.result = '';
        calculator.justEvaluated = false;
    }
}

function appendOperator(calculator, operator) {
    prepare(calculator, true);

    if (calculator.expression === '') {
        if (operator === '-') {
            calculator.expression = '-';
        }

        return;
    }

    const last = calculator.expression.slice(-1);

    if ('+-*/^'.includes(last)) {
        calculator.expression = calculator.expression.slice(0, -1) + operator;

        return;
    }

    if (last === '(') {
        if (operator === '-') {
            calculator.expression += operator;
        }

        return;
    }

    calculator.expression += operator;
}

function appendDecimal(calculator) {
    prepare(calculator);

    if (calculator.expression === '' || /[+\-*/^(]$/.test(calculator.expression)) {
        calculator.expression += '0.';

        return;
    }

    const match = calculator.expression.match(/(\d*\.?\d+(?:[eE][+-]?\d+)?)$/);

    if (match) {
        if (match[1].includes('.')) {
            return;
        }

        calculator.expression += '.';

        return;
    }

    calculator.expression += '×0.';
}

function appendPostfix(calculator, postfix) {
    prepare(calculator, true);

    if (endsWithValue(calculator.expression)) {
        calculator.expression += postfix;
    }
}

function toggleLastSign(calculator) {
    if (calculator.error) {
        reset(calculator);
    }

    if (calculator.justEvaluated) {
        calculator.expression = calculator.result;
        calculator.result = '';
        calculator.justEvaluated = false;
    }

    const match = calculator.expression.match(/(\d*\.?\d+(?:[eE][+-]?\d+)?)$/);

    if (!match) {
        if (calculator.expression === '' || /[+\-*/^(]$/.test(calculator.expression)) {
            calculator.expression += '-';
        }

        return;
    }

    const start = match.index;
    const before = calculator.expression.slice(0, start);
    const number = match[1];

    if (before.endsWith('-') && (before.length === 1 || /[+\-*/^(]$/.test(before.slice(0, -1)))) {
        calculator.expression = before.slice(0, -1) + number;
    } else {
        calculator.expression = before + '-' + number;
    }
}

function computeResult(calculator, angleMode) {
    if (calculator.error || !calculator.expression) {
        return;
    }

    try {
        const value = evaluateExpression(calculator.expression, { angleMode });
        calculator.result = formatNumber(value);
        calculator.justEvaluated = true;
    } catch (error) {
        calculator.error = error instanceof Error ? error.message : 'Expresión inválida.';
        calculator.result = '';
    }
}

function preview(calculator, angleMode) {
    if (!calculator.expression || calculator.justEvaluated || calculator.error) {
        return '';
    }

    try {
        return formatNumber(evaluateExpression(calculator.expression, { angleMode }));
    } catch {
        return '';
    }
}

function handleKey(calculator, event, scientific = false) {
    if (event.metaKey || event.ctrlKey || event.altKey) {
        return;
    }

    const target = event.target;

    if (
        target &&
        (['INPUT', 'TEXTAREA', 'SELECT'].includes(target.tagName) || target.isContentEditable)
    ) {
        return;
    }

    const key = event.key;

    if (/^\d$/.test(key)) {
        event.preventDefault();
        calculator.digit(key);

        return;
    }

    if (key === '.' || key === ',') {
        event.preventDefault();
        calculator.decimal();

        return;
    }

    if (['+', '-', '*', '/'].includes(key)) {
        event.preventDefault();
        calculator.operator(key);

        return;
    }

    if (key === '%') {
        event.preventDefault();
        calculator.postfix('%');

        return;
    }

    if (key === 'Enter' || key === '=') {
        event.preventDefault();
        calculator.equals();

        return;
    }

    if (key === 'Backspace') {
        event.preventDefault();
        calculator.backspace();

        return;
    }

    if (key === 'Escape' || key === 'Delete') {
        event.preventDefault();
        calculator.clear();

        return;
    }

    if (!scientific) {
        return;
    }

    if (key === '^') {
        event.preventDefault();
        calculator.power();

        return;
    }

    if (key === '(') {
        event.preventDefault();
        calculator.openParen();

        return;
    }

    if (key === ')') {
        event.preventDefault();
        calculator.closeParen();

        return;
    }

    if (key === '!') {
        event.preventDefault();
        calculator.postfix('!');
    }
}

export function basicCalculator() {
    return {
        expression: '',
        result: '',
        error: '',
        justEvaluated: false,

        get displayExpression() {
            return this.expression === '' ? '0' : prettify(this.expression);
        },

        get preview() {
            return preview(this, 'DEG');
        },

        get displayResult() {
            return formatDisplayNumber(this.result);
        },

        get displayPreview() {
            return formatDisplayNumber(this.preview);
        },

        reset() {
            reset(this);
        },

        clear() {
            reset(this);
        },

        digit(value) {
            prepare(this);

            if (this.expression === '0') {
                this.expression = value;

                return;
            }

            this.expression += value;
        },

        decimal() {
            appendDecimal(this);
        },

        operator(operator) {
            appendOperator(this, operator);
        },

        postfix(postfix) {
            appendPostfix(this, postfix);
        },

        toggleSign() {
            toggleLastSign(this);
        },

        backspace() {
            if (this.error || this.justEvaluated) {
                reset(this);

                return;
            }

            this.expression = this.expression.slice(0, -1);
        },

        equals() {
            computeResult(this, 'DEG');
        },

        handleKey(event) {
            handleKey(this, event);
        },
    };
}

export function scientificCalculator() {
    const functionSuffixes = ['sin(', 'cos(', 'tan(', 'ln(', 'log(', '√(', '1/('];

    return {
        expression: '',
        result: '',
        error: '',
        justEvaluated: false,
        angleMode: 'DEG',

        get displayExpression() {
            return this.expression === '' ? '0' : prettify(this.expression);
        },

        get preview() {
            return preview(this, this.angleMode);
        },

        get displayResult() {
            return formatDisplayNumber(this.result);
        },

        get displayPreview() {
            return formatDisplayNumber(this.preview);
        },

        reset() {
            reset(this);
        },

        clear() {
            reset(this);
        },

        toggleAngle() {
            this.angleMode = this.angleMode === 'DEG' ? 'RAD' : 'DEG';

            if (this.justEvaluated && this.expression) {
                try {
                    this.result = formatNumber(
                        evaluateExpression(this.expression, { angleMode: this.angleMode }),
                    );
                } catch {
                    this.result = '';
                }
            }
        },

        digit(value) {
            prepare(this);

            if (this.expression === '0') {
                this.expression = value;

                return;
            }

            this.expression += value;
        },

        decimal() {
            appendDecimal(this);
        },

        operator(operator) {
            appendOperator(this, operator);
        },

        constant(symbol) {
            prepare(this);
            this.expression += symbol;
        },

        func(symbol) {
            prepare(this);
            this.expression += `${symbol}(`;
        },

        openParen() {
            prepare(this);
            this.expression += '(';
        },

        closeParen() {
            if (this.error || this.justEvaluated) {
                return;
            }

            const opens = (this.expression.match(/\(/g) || []).length;
            const closes = (this.expression.match(/\)/g) || []).length;

            if (opens > closes && endsWithValue(this.expression)) {
                this.expression += ')';
            }
        },

        postfix(postfix) {
            appendPostfix(this, postfix);
        },

        power() {
            appendOperator(this, '^');
        },

        square() {
            prepare(this, true);

            if (endsWithValue(this.expression)) {
                this.expression += '^2';
            }
        },

        reciprocal() {
            if (this.error) {
                reset(this);
            }

            if (this.justEvaluated) {
                this.expression = this.result;
                this.result = '';
                this.justEvaluated = false;
            }

            if (this.expression === '' || /[+\-*/^(]$/.test(this.expression)) {
                this.expression += '1/(';

                return;
            }

            this.expression = `1/(${this.expression})`;
        },

        toggleSign() {
            toggleLastSign(this);
        },

        backspace() {
            if (this.error || this.justEvaluated) {
                reset(this);

                return;
            }

            for (const suffix of functionSuffixes) {
                if (this.expression.endsWith(suffix)) {
                    this.expression = this.expression.slice(0, -suffix.length);

                    return;
                }
            }

            this.expression = this.expression.slice(0, -1);
        },

        equals() {
            computeResult(this, this.angleMode);
        },

        handleKey(event) {
            handleKey(this, event, true);
        },
    };
}
