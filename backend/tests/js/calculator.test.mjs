import assert from 'node:assert/strict';
import test from 'node:test';
import { CalculatorError, evaluateExpression, formatNumber } from '../../resources/js/calculator.js';
import { basicCalculator, scientificCalculator } from '../../resources/js/calculator-ui.js';

function assertClose(actual, expected, epsilon = 1e-9) {
    assert.ok(
        Math.abs(actual - expected) <= epsilon,
        `Expected ${actual} to be within ${epsilon} of ${expected}`,
    );
}

test('resuelve operaciones básicas con precedencia y paréntesis', () => {
    assert.equal(evaluateExpression('2+3*4'), 14);
    assert.equal(evaluateExpression('(2+3)*4'), 20);
    assert.equal(evaluateExpression('10-4/2'), 8);
    assert.equal(evaluateExpression('-2^2'), -4);
    assert.equal(evaluateExpression('(-2)^2'), 4);
    assert.equal(evaluateExpression('2^3^2'), 512);
    assert.equal(evaluateExpression('2^-3'), 0.125);
});

test('soporta multiplicación implícita, constantes y postfijos', () => {
    assert.equal(evaluateExpression('2(3+4)'), 14);
    assertClose(evaluateExpression('2π'), 2 * Math.PI);
    assert.equal(evaluateExpression('50%'), 0.5);
    assert.equal(evaluateExpression('200*10%'), 20);
    assert.equal(evaluateExpression('5!'), 120);
    assert.equal(evaluateExpression('5!+1'), 121);
    assertClose(evaluateExpression('3%+2'), 2.03);
});

test('evalúa funciones científicas en grados y radianes', () => {
    assertClose(evaluateExpression('sin(30)', { angleMode: 'DEG' }), 0.5);
    assertClose(evaluateExpression('cos(60)', { angleMode: 'DEG' }), 0.5);
    assertClose(evaluateExpression('tan(45)', { angleMode: 'DEG' }), 1);
    assertClose(evaluateExpression('sin(π/2)', { angleMode: 'RAD' }), 1);
    assertClose(evaluateExpression('cos(π)', { angleMode: 'RAD' }), -1);
    assertClose(evaluateExpression('sin(30'), 0.5);
    assertClose(evaluateExpression('2sin(30)'), 1);
    assertClose(evaluateExpression('sin(30)^2'), 0.25);
    assertClose(evaluateExpression('ln(e)'), 1);
    assertClose(evaluateExpression('log(1000)'), 3);
    assert.equal(evaluateExpression('√(81)'), 9);
    assert.equal(evaluateExpression('sqrt(16)'), 4);
});

test('formatea resultados y permite reutilizarlos', () => {
    assert.equal(formatNumber(0.1 + 0.2), '0.3');
    assert.equal(formatNumber(-0), '0');
    assert.equal(formatNumber(1 / 3), '0.333333333333');
    assert.equal(formatNumber(1e21), '1e21');
    assert.equal(formatNumber(1e-10), '1e-10');
    assert.equal(evaluateExpression(formatNumber(1e21)), 1e21);
    assert.equal(evaluateExpression(formatNumber(1e-10)), 1e-10);
    assert.equal(evaluateExpression(formatNumber(evaluateExpression('0.1+0.2')) + '+1'), 1.3);
});

test('rechaza expresiones inválidas y operaciones sin resultado real', () => {
    for (const expression of [
        '',
        '1/0',
        '2++',
        '2+*3',
        '2..3',
        'sin(',
        '2+3)',
        'sqrt(-1)',
        'log(0)',
        'ln(-2)',
        'tan(90)',
        '(-1)!',
        'foo(2)',
    ]) {
        assert.throws(() => evaluateExpression(expression), CalculatorError, expression);
    }
});

test('la calculadora básica gestiona dígitos, operadores, porcentaje y reinicio', () => {
    const calculator = basicCalculator();

    calculator.digit('2');
    calculator.operator('+');
    calculator.digit('3');
    assert.equal(calculator.displayExpression, '2+3');
    assert.equal(calculator.preview, '5');

    calculator.equals();
    assert.equal(calculator.result, '5');
    assert.equal(calculator.justEvaluated, true);

    calculator.operator('*');
    calculator.digit('4');
    calculator.equals();
    assert.equal(calculator.result, '20');

    calculator.clear();
    calculator.digit('5');
    calculator.postfix('%');
    calculator.equals();
    assert.equal(calculator.result, '0.05');

    calculator.clear();
    calculator.decimal();
    calculator.digit('5');
    assert.equal(calculator.displayExpression, '0.5');

    calculator.clear();
    calculator.digit('9');
    calculator.toggleSign();
    assert.equal(calculator.displayExpression, '−9');
});

test('la calculadora científica gestiona funciones, ángulo, inverso y errores', () => {
    const calculator = scientificCalculator();

    calculator.func('sin');
    calculator.digit('3');
    calculator.digit('0');
    calculator.equals();
    assert.equal(calculator.result, '0.5');

    calculator.clear();
    calculator.digit('9');
    calculator.square();
    calculator.equals();
    assert.equal(calculator.result, '81');

    calculator.clear();
    calculator.digit('9');
    calculator.reciprocal();
    calculator.equals();
    assertClose(Number(calculator.result), 1 / 9, 1e-10);

    calculator.clear();
    calculator.digit('2');
    calculator.operator('+');
    calculator.digit('3');
    calculator.equals();
    assert.equal(calculator.result, '5');
    calculator.operator('*');
    calculator.digit('4');
    calculator.equals();
    assert.equal(calculator.result, '20');

    calculator.clear();
    calculator.toggleAngle();
    assert.equal(calculator.angleMode, 'RAD');
    calculator.func('sin');
    calculator.constant('π');
    calculator.operator('/');
    calculator.digit('2');
    calculator.equals();
    assert.equal(calculator.result, '1');

    calculator.clear();
    calculator.digit('1');
    calculator.operator('/');
    calculator.digit('0');
    calculator.equals();
    assert.match(calculator.error, /dividir entre cero/i);
});
