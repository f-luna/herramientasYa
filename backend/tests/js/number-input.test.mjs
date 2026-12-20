import assert from 'node:assert/strict';
import test from 'node:test';
import { formatDisplayNumber, formatNumberInput } from '../../resources/js/number-input.js';
import { basicCalculator } from '../../resources/js/calculator-ui.js';

test('formatea miles con puntos mientras se escribe', () => {
    assert.equal(formatNumberInput('2000000'), '2.000.000');
    assert.equal(formatNumberInput('2.000.000'), '2.000.000');
    assert.equal(formatNumberInput('2000'), '2.000');
    assert.equal(formatNumberInput('1234567'), '1.234.567');
    assert.equal(formatNumberInput('0012345'), '12.345');
    assert.equal(formatNumberInput('0'), '0');
});

test('mantiene la coma decimal y permite seguir escribiendo', () => {
    assert.equal(formatNumberInput('2000000,5'), '2.000.000,5');
    assert.equal(formatNumberInput('1234,50'), '1.234,50');
    assert.equal(formatNumberInput('1234,'), '1.234,');
    assert.equal(formatNumberInput(',5'), '0,5');
    assert.equal(formatNumberInput('1234.5'), '1.234,5');
    assert.equal(formatNumberInput('1234.56'), '1.234,56');
    assert.equal(formatNumberInput('1234.'), '1.234,');
    assert.equal(formatNumberInput('0.500'), '0,500');
});

test('no rompe el agrupado al agregar dígitos a un número ya formateado', () => {
    assert.equal(formatNumberInput('2.0000'), '20.000');
    assert.equal(formatNumberInput('1.2345'), '12.345');
    assert.equal(formatNumberInput('2.000.'), '2.000,');
});

test('formatea negativos y entradas vacías', () => {
    assert.equal(formatNumberInput('-'), '-');
    assert.equal(formatNumberInput('-2000'), '-2.000');
    assert.equal(formatNumberInput('-2000,5'), '-2.000,5');
    assert.equal(formatNumberInput(''), '');
});

test('formatea números de resultados para mostrar', () => {
    assert.equal(formatDisplayNumber('1234567.89'), '1.234.567,89');
    assert.equal(formatDisplayNumber('0.5'), '0,5');
    assert.equal(formatDisplayNumber('-1234.5'), '-1.234,5');
    assert.equal(formatDisplayNumber('1e21'), '1e21');
    assert.equal(formatDisplayNumber(''), '');
});

test('las calculadoras muestran resultados con separadores de miles', () => {
    const calculator = basicCalculator();
    calculator.expression = '1000000+234567';

    assert.equal(calculator.preview, '1234567');
    assert.equal(calculator.displayPreview, '1.234.567');

    calculator.equals();

    assert.equal(calculator.result, '1234567');
    assert.equal(calculator.displayResult, '1.234.567');
});
