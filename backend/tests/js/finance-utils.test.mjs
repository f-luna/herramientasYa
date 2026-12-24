import assert from 'node:assert/strict';
import test from 'node:test';
import {
    calculateCompoundInterest,
    calculateInflation,
    calculateInstallments,
    calculateLoan,
    calculateNetSalary,
    calculateProfitability,
    calculateSavings,
    calculateTip,
    formatDecimal,
    formatMoney,
    formatPercent,
    parseFinanceNumber,
} from '../../resources/js/finance-utils.js';

function assertClose(actual, expected, epsilon = 0.02) {
    assert.ok(
        Math.abs(actual - expected) <= epsilon,
        `Expected ${actual} to be within ${epsilon} of ${expected}`,
    );
}

test('interpreta y formatea números financieros en formato español', () => {
    assert.equal(parseFinanceNumber('1.234,56'), 1234.56);
    assert.equal(parseFinanceNumber('1234,5'), 1234.5);
    assert.equal(parseFinanceNumber('1.500'), 1500);
    assert.equal(parseFinanceNumber('0.5'), 0.5);
    assert.equal(parseFinanceNumber('-2.000,25'), -2000.25);
    assert.equal(parseFinanceNumber('abc'), null);
    assert.equal(parseFinanceNumber(''), null);

    assert.equal(formatMoney(1234.5), '$ 1.234,50');
    assert.equal(formatMoney(-50), '$ -50,00');
    assert.equal(formatDecimal(1234.5), '1.234,5');
    assert.equal(formatDecimal(33.333, 2), '33,33');
    assert.equal(formatPercent(33.333), '33,33 %');
    assert.equal(formatMoney(null), '—');
});

test('calcula préstamos con cuota fija y tabla de amortización', () => {
    const zeroRate = calculateLoan({ principal: 1000, annualRate: 0, months: 10 });

    assert.equal(zeroRate.error, null);
    assert.equal(zeroRate.monthlyPayment, 100);
    assert.equal(zeroRate.totalPaid, 1000);
    assert.equal(zeroRate.totalInterest, 0);
    assert.equal(zeroRate.schedule.length, 10);
    assert.equal(zeroRate.schedule.at(-1).balance, 0);

    const loan = calculateLoan({ principal: 10000, annualRate: 12, months: 12 });

    assert.equal(loan.error, null);
    assertClose(loan.monthlyPayment, 888.49);
    assert.equal(loan.schedule.length, 12);
    assert.equal(loan.schedule.at(-1).balance, 0);
    assert.ok(loan.totalPaid > 10000);
    assert.ok(loan.totalInterest > 0);
    assertClose(loan.totalPaid, loan.schedule.reduce((sum, row) => sum + row.payment, 0), 0.01);

    assert.match(calculateLoan({ principal: 0, annualRate: 10, months: 12 }).error, /mayor que cero/);
    assert.match(calculateLoan({ principal: 1000, annualRate: -1, months: 12 }).error, /tasa anual/);
    assert.match(calculateLoan({ principal: 1000, annualRate: 10, months: 12.5 }).error, /entero/);
});

test('calcula cuotas con pago inicial, interés opcional y redondeo', () => {
    const result = calculateInstallments({
        total: 1000,
        downPayment: 100,
        installments: 3,
        annualRate: 0,
    });

    assert.equal(result.error, null);
    assert.equal(result.financedAmount, 900);
    assert.equal(result.installmentAmount, 300);
    assert.equal(result.totalPaid, 1000);
    assert.equal(result.totalInterest, 0);
    assert.equal(result.schedule.length, 3);
    assert.equal(result.schedule.at(-1).balance, 0);

    const rounded = calculateInstallments({
        total: 1000,
        downPayment: 0,
        installments: 3,
        annualRate: 0,
    });

    assert.deepEqual(rounded.schedule.map((row) => row.payment), [333.33, 333.33, 333.34]);

    const financed = calculateInstallments({
        total: 10000,
        downPayment: 0,
        installments: 12,
        annualRate: 12,
    });

    assert.equal(financed.error, null);
    assertClose(financed.installmentAmount, 888.49);
    assert.ok(financed.totalInterest > 0);
    assert.equal(financed.schedule.at(-1).balance, 0);

    assert.match(calculateInstallments({ total: 0, installments: 3 }).error, /total/);
    assert.match(calculateInstallments({ total: 100, downPayment: 100, installments: 3 }).error, /menor/);
    assert.match(calculateInstallments({ total: 100, installments: 0 }).error, /cuotas/);
});

test('proyecta interés compuesto con aportes y frecuencia de capitalización', () => {
    const result = calculateCompoundInterest({
        principal: 1000,
        monthlyContribution: 0,
        annualRate: 12,
        years: 1,
        compoundsPerYear: 12,
        timing: 'end',
    });

    assert.equal(result.error, null);
    assert.equal(result.finalBalance, 1126.83);
    assert.equal(result.totalInvested, 1000);
    assert.equal(result.interestEarned, 126.83);
    assert.equal(result.schedule.length, 1);
    assert.equal(result.schedule[0].label, 'Año 1');

    const zeroRate = calculateCompoundInterest({
        principal: 1000,
        monthlyContribution: 100,
        annualRate: 0,
        years: 1,
    });

    assert.equal(zeroRate.finalBalance, 2200);
    assert.equal(zeroRate.totalInvested, 2200);
    assert.equal(zeroRate.interestEarned, 0);

    const beginning = calculateCompoundInterest({
        principal: 1000,
        monthlyContribution: 100,
        annualRate: 10,
        years: 1,
        timing: 'begin',
    });

    const end = calculateCompoundInterest({
        principal: 1000,
        monthlyContribution: 100,
        annualRate: 10,
        years: 1,
        timing: 'end',
    });

    assert.ok(beginning.finalBalance > end.finalBalance);

    const annualCompounding = calculateCompoundInterest({
        principal: 1000,
        annualRate: 12,
        years: 1,
        compoundsPerYear: 1,
    });

    assert.equal(annualCompounding.finalBalance, 1120);
    assert.match(calculateCompoundInterest({ principal: 0, monthlyContribution: 0, years: 1 }).error, /capital inicial/);
    assert.match(calculateCompoundInterest({ principal: 1000, years: 0 }).error, /plazo/);
    assert.match(calculateCompoundInterest({ principal: 1000, years: 1, compoundsPerYear: 3 }).error, /frecuencia/);
});

test('calcula salario neto con deducciones configurables', () => {
    const result = calculateNetSalary({
        gross: 2000,
        periodsPerYear: 12,
        incomeTaxRate: 10,
        socialSecurityRate: 5,
        otherDeductions: 100,
    });

    assert.equal(result.error, null);
    assert.equal(result.grossPeriod, 2000);
    assert.equal(result.incomeTax, 200);
    assert.equal(result.socialSecurity, 100);
    assert.equal(result.otherDeductions, 100);
    assert.equal(result.totalDeductions, 400);
    assert.equal(result.netPeriod, 1600);
    assert.equal(result.grossAnnual, 24000);
    assert.equal(result.totalDeductionsAnnual, 4800);
    assert.equal(result.netAnnual, 19200);
    assert.equal(result.effectiveDeductionRate, 20);

    const biweekly = calculateNetSalary({
        gross: 1000,
        periodsPerYear: 24,
        incomeTaxRate: 10,
        socialSecurityRate: 5,
        otherDeductions: 0,
    });

    assert.equal(biweekly.netPeriod, 850);
    assert.equal(biweekly.netAnnual, 20400);

    assert.match(calculateNetSalary({ gross: 0 }).error, /mayor que cero/);
    assert.match(calculateNetSalary({ gross: 1000, incomeTaxRate: 110 }).error, /entre 0/);
    assert.match(
        calculateNetSalary({ gross: 100, incomeTaxRate: 90, socialSecurityRate: 20 }).error,
        /superar/,
    );
});

test('calcula rentabilidad, margen y ROI', () => {
    const positive = calculateProfitability({ cost: 1000, revenue: 1500 });

    assert.equal(positive.error, null);
    assert.equal(positive.profit, 500);
    assert.equal(positive.roi, 50);
    assert.equal(positive.margin, 33.33);

    const negative = calculateProfitability({ cost: 200, revenue: 150 });

    assert.equal(negative.profit, -50);
    assert.equal(negative.roi, -25);
    assert.equal(negative.margin, -33.33);

    const zeroRevenue = calculateProfitability({ cost: 200, revenue: 0 });

    assert.equal(zeroRevenue.profit, -200);
    assert.equal(zeroRevenue.roi, -100);
    assert.equal(zeroRevenue.margin, null);

    assert.match(calculateProfitability({ cost: 0, revenue: 100 }).error, /mayor que cero/);
    assert.match(calculateProfitability({ cost: 100, revenue: -1 }).error, /negativo/);
});

test('proyecta ahorro y calcula el aporte mensual necesario', () => {
    const project = calculateSavings({
        mode: 'project',
        initial: 1000,
        monthlyContribution: 100,
        annualRate: 0,
        years: 1,
    });

    assert.equal(project.error, null);
    assert.equal(project.finalBalance, 2200);
    assert.equal(project.totalInvested, 2200);
    assert.equal(project.interestEarned, 0);
    assert.equal(project.schedule.length, 1);

    const goal = calculateSavings({
        mode: 'goal',
        initial: 0,
        target: 5000,
        annualRate: 0,
        years: 2,
    });

    assert.equal(goal.error, null);
    assert.equal(goal.requiredMonthly, 208.33);
    assertClose(goal.finalBalance, 5000, 0.1);

    const alreadyReached = calculateSavings({
        mode: 'goal',
        initial: 2000,
        target: 1000,
        annualRate: 0,
        years: 1,
    });

    assert.equal(alreadyReached.requiredMonthly, 0);
    assert.equal(alreadyReached.finalBalance, 2000);

    const compound = calculateSavings({
        mode: 'project',
        initial: 1000,
        monthlyContribution: 100,
        annualRate: 12,
        years: 1,
    });

    assert.ok(compound.interestEarned > 0);
    assert.ok(compound.finalBalance > compound.totalInvested);

    assert.match(calculateSavings({ mode: 'project', initial: 0, monthlyContribution: 100, years: 0 }).error, /plazo/);
    assert.match(calculateSavings({ mode: 'goal', initial: 0, target: 0, years: 1 }).error, /meta/);
});

test('calcula propinas, total y división entre personas', () => {
    const result = calculateTip({ bill: 100, tipPercent: 15, people: 2 });

    assert.equal(result.error, null);
    assert.equal(result.tip, 15);
    assert.equal(result.total, 115);
    assert.equal(result.tipPerPerson, 7.5);
    assert.equal(result.totalPerPerson, 57.5);

    const rounded = calculateTip({ bill: 100, tipPercent: 12.5, people: 2, roundUp: true });

    assert.equal(rounded.total, 113);
    assert.equal(rounded.tip, 13);
    assert.equal(rounded.totalPerPerson, 56.5);

    assert.match(calculateTip({ bill: 0, tipPercent: 10, people: 1 }).error, /cuenta/);
    assert.match(calculateTip({ bill: 100, tipPercent: 110, people: 1 }).error, /propina/);
    assert.match(calculateTip({ bill: 100, tipPercent: 10, people: 0 }).error, /personas/);
});

test('calcula inflación, costo futuro y pérdida de poder adquisitivo', () => {
    const result = calculateInflation({ amount: 1000, annualRate: 5, years: 2 });

    assert.equal(result.error, null);
    assert.equal(result.futureCost, 1102.5);
    assert.equal(result.purchasingPower, 907.03);
    assert.equal(result.purchasingPowerLoss, 92.97);
    assert.equal(result.lossPercent, 9.3);
    assert.equal(result.cumulativeInflationPercent, 10.25);

    const noInflation = calculateInflation({ amount: 1000, annualRate: 0, years: 5 });

    assert.equal(noInflation.futureCost, 1000);
    assert.equal(noInflation.purchasingPower, 1000);
    assert.equal(noInflation.purchasingPowerLoss, 0);

    const deflation = calculateInflation({ amount: 1000, annualRate: -5, years: 1 });

    assert.equal(deflation.futureCost, 950);
    assert.equal(deflation.purchasingPower, 1052.63);

    assert.match(calculateInflation({ amount: 0, annualRate: 5, years: 1 }).error, /monto/);
    assert.match(calculateInflation({ amount: 1000, annualRate: -100, years: 1 }).error, /inflación/);
    assert.match(calculateInflation({ amount: 1000, annualRate: 5, years: -1 }).error, /plazo/);
});
