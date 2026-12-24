function round(value, decimals = 2) {
    if (!Number.isFinite(value)) {
        return 0;
    }

    const factor = 10 ** decimals;

    return Math.round((value + Number.EPSILON * Math.sign(value || 1)) * factor) / factor;
}

export function parseFinanceNumber(value) {
    if (typeof value === 'number') {
        return Number.isFinite(value) ? value : null;
    }

    let text = String(value ?? '').trim().replace(/[\s\u00A0\u202F]/g, '');

    if (text === '') {
        return null;
    }

    const negative = text.startsWith('-');

    if (negative || text.startsWith('+')) {
        text = text.slice(1);
    }

    if (text === '' || !/^[0-9.,]+$/.test(text)) {
        return null;
    }

    const lastDot = text.lastIndexOf('.');
    const lastComma = text.lastIndexOf(',');
    let normalized = null;

    if (lastDot !== -1 && lastComma !== -1) {
        normalized = lastComma > lastDot
            ? text.replaceAll('.', '').replace(',', '.')
            : text.replaceAll(',', '');
    } else if (lastDot !== -1) {
        if ((text.match(/\./g) ?? []).length > 1) {
            normalized = /^(?!0)\d{1,3}(\.\d{3})+$/.test(text)
                ? text.replaceAll('.', '')
                : null;
        } else if (/^(?!0)\d{1,3}\.\d{3}$/.test(text)) {
            normalized = text.replaceAll('.', '');
        } else {
            normalized = text;
        }
    } else if (lastComma !== -1) {
        normalized = /^\d{1,3}(,\d{3}){2,}$/.test(text)
            ? text.replaceAll(',', '')
            : text.replace(',', '.');
    } else {
        normalized = text;
    }

    if (normalized === null) {
        return null;
    }

    const number = Number(normalized);

    if (!Number.isFinite(number)) {
        return null;
    }

    return (negative ? -1 : 1) * number;
}

export function formatMoney(value) {
    if (!Number.isFinite(value)) {
        return '—';
    }

    const safe = Math.abs(value) < 0.005 ? 0 : value;
    const fixed = Math.abs(safe).toFixed(2);
    const [integer, decimals] = fixed.split('.');
    const grouped = integer.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    const sign = safe < 0 ? '-' : '';

    return `$ ${sign}${grouped},${decimals}`;
}

export function formatDecimal(value, maxDecimals = 2) {
    if (!Number.isFinite(value)) {
        return '—';
    }

    const safe = Math.abs(value) < 0.0000001 ? 0 : value;
    const fixed = safe.toFixed(maxDecimals).replace(/\.?0+$/, '');
    const negative = fixed.startsWith('-');
    const unsigned = negative ? fixed.slice(1) : fixed;
    const [integer, decimals] = unsigned.split('.');
    const grouped = integer.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    return `${negative ? '-' : ''}${grouped}${decimals ? `,${decimals}` : ''}`;
}

export function formatPercent(value) {
    if (!Number.isFinite(value)) {
        return '—';
    }

    return `${formatDecimal(value, 2)} %`;
}

function monthlyPaymentRaw(principal, monthlyRate, months) {
    if (principal < 0 || months <= 0 || monthlyRate < 0) {
        return null;
    }

    if (monthlyRate === 0) {
        return principal / months;
    }

    const factor = (1 + monthlyRate) ** months;

    if (!Number.isFinite(factor)) {
        return null;
    }

    const denominator = factor - 1;

    if (denominator === 0) {
        return null;
    }

    const payment = (principal * monthlyRate * factor) / denominator;

    return Number.isFinite(payment) ? payment : null;
}

function amortizationSchedule(principal, monthlyRate, months) {
    const rawPayment = monthlyPaymentRaw(principal, monthlyRate, months);

    if (rawPayment === null || !Number.isFinite(rawPayment)) {
        return null;
    }

    const payment = round(rawPayment);
    let balance = round(principal);
    let totalPaid = 0;
    let totalInterest = 0;
    const schedule = [];

    for (let number = 1; number <= months; number++) {
        const interest = round(balance * monthlyRate);
        const due = round(balance + interest);
        const amount = number === months ? due : Math.min(payment, due);

        if (!Number.isFinite(amount) || !Number.isFinite(interest)) {
            return null;
        }

        const principalPart = round(amount - interest);
        const nextBalance = round(Math.max(0, balance - principalPart));

        schedule.push({
            number,
            payment: round(amount),
            interest: round(interest),
            principal: round(principalPart),
            balance: nextBalance,
        });

        totalPaid = round(totalPaid + amount);
        totalInterest = round(totalInterest + interest);
        balance = nextBalance;
    }

    return {
        monthlyPayment: payment,
        totalPaid,
        totalInterest,
        schedule,
    };
}

export function calculateLoan({ principal, annualRate = 0, months }) {
    if (!Number.isFinite(principal) || principal === null || principal <= 0) {
        return {
            error: 'El monto del préstamo debe ser mayor que cero.',
            monthlyPayment: null,
            totalPaid: null,
            totalInterest: null,
            schedule: [],
        };
    }

    if (!Number.isFinite(annualRate) || annualRate === null || annualRate < 0 || annualRate > 1000) {
        return {
            error: 'La tasa anual debe estar entre 0 % y 1000 %.',
            monthlyPayment: null,
            totalPaid: null,
            totalInterest: null,
            schedule: [],
        };
    }

    if (!Number.isInteger(months) || months < 1 || months > 1200) {
        return {
            error: 'El plazo debe ser un número entero de meses entre 1 y 1200.',
            monthlyPayment: null,
            totalPaid: null,
            totalInterest: null,
            schedule: [],
        };
    }

    const result = amortizationSchedule(principal, annualRate / 100 / 12, months);

    if (!result) {
        return {
            error: 'Los parámetros producen un resultado fuera de rango.',
            monthlyPayment: null,
            totalPaid: null,
            totalInterest: null,
            schedule: [],
        };
    }

    return {
        error: null,
        principal: round(principal),
        annualRate,
        months,
        ...result,
    };
}

export function calculateInstallments({ total, downPayment = 0, installments, annualRate = 0 }) {
    const empty = {
        error: null,
        total: null,
        downPayment: null,
        financedAmount: null,
        installmentAmount: null,
        totalPaid: null,
        totalInterest: null,
        schedule: [],
    };

    if (!Number.isFinite(total) || total === null || total <= 0) {
        return { ...empty, error: 'El monto total debe ser mayor que cero.' };
    }

    if (!Number.isFinite(downPayment) || downPayment === null || downPayment < 0) {
        return { ...empty, error: 'El pago inicial no puede ser negativo.' };
    }

    if (downPayment >= total) {
        return { ...empty, error: 'El pago inicial debe ser menor que el monto total.' };
    }

    if (!Number.isInteger(installments) || installments < 1 || installments > 1200) {
        return { ...empty, error: 'El número de cuotas debe ser un entero entre 1 y 1200.' };
    }

    if (!Number.isFinite(annualRate) || annualRate === null || annualRate < 0 || annualRate > 1000) {
        return { ...empty, error: 'La tasa anual debe estar entre 0 % y 1000 %.' };
    }

    const financedAmount = round(total - downPayment);
    const result = amortizationSchedule(financedAmount, annualRate / 100 / 12, installments);

    if (!result) {
        return { ...empty, error: 'Los parámetros producen un resultado fuera de rango.' };
    }

    return {
        error: null,
        total: round(total),
        downPayment: round(downPayment),
        financedAmount,
        installmentAmount: result.monthlyPayment,
        totalPaid: round(downPayment + result.totalPaid),
        totalInterest: result.totalInterest,
        schedule: result.schedule,
    };
}

function monthlyRateFromAnnual(annualRate, compoundsPerYear = 12) {
    return ((1 + (annualRate / 100) / compoundsPerYear) ** (compoundsPerYear / 12)) - 1;
}

function simulateMonthlyBalance({ initial, monthlyContribution, monthlyRate, months, timing = 'end' }) {
    let balance = initial;
    let totalContributions = 0;
    const schedule = [];

    for (let month = 1; month <= months; month++) {
        if (timing === 'begin') {
            balance += monthlyContribution;
            totalContributions += monthlyContribution;
        }

        balance += balance * monthlyRate;

        if (timing !== 'begin') {
            balance += monthlyContribution;
            totalContributions += monthlyContribution;
        }

        if (month % 12 === 0 || month === months) {
            schedule.push({
                month,
                label: month % 12 === 0 ? `Año ${month / 12}` : `Mes ${month}`,
                balance: round(balance),
                invested: round(initial + totalContributions),
                interest: round(balance - initial - totalContributions),
            });
        }
    }

    const finalBalance = round(balance);
    const totalInvested = round(initial + totalContributions);

    return {
        finalBalance,
        totalContributions: round(totalContributions),
        totalInvested,
        interestEarned: round(balance - initial - totalContributions),
        schedule,
    };
}

export function calculateCompoundInterest({
    principal = 0,
    monthlyContribution = 0,
    annualRate = 0,
    years,
    compoundsPerYear = 12,
    timing = 'end',
}) {
    const empty = {
        error: null,
        principal: null,
        monthlyContribution: null,
        finalBalance: null,
        totalInvested: null,
        interestEarned: null,
        schedule: [],
    };

    if (!Number.isFinite(principal) || principal === null || principal < 0) {
        return { ...empty, error: 'El capital inicial no puede ser negativo.' };
    }

    if (!Number.isFinite(monthlyContribution) || monthlyContribution === null || monthlyContribution < 0) {
        return { ...empty, error: 'El aporte mensual no puede ser negativo.' };
    }

    if (principal === 0 && monthlyContribution === 0) {
        return { ...empty, error: 'Introduce un capital inicial o un aporte mensual.' };
    }

    if (!Number.isFinite(annualRate) || annualRate === null || annualRate < 0 || annualRate > 1000) {
        return { ...empty, error: 'La tasa anual debe estar entre 0 % y 1000 %.' };
    }

    if (!Number.isFinite(years) || years === null || years <= 0 || years > 100) {
        return { ...empty, error: 'El plazo debe ser mayor que cero y menor o igual a 100 años.' };
    }

    if (![1, 2, 4, 12, 365].includes(Number(compoundsPerYear))) {
        return { ...empty, error: 'La frecuencia de capitalización no es válida.' };
    }

    if (!['begin', 'end'].includes(timing)) {
        return { ...empty, error: 'El momento del aporte no es válido.' };
    }

    const months = Math.max(1, Math.round(years * 12));
    const monthlyRate = monthlyRateFromAnnual(annualRate, Number(compoundsPerYear));

    if (!Number.isFinite(monthlyRate) || monthlyRate <= -1) {
        return { ...empty, error: 'La tasa anual produce un resultado fuera de rango.' };
    }

    const result = simulateMonthlyBalance({
        initial: principal,
        monthlyContribution,
        monthlyRate,
        months,
        timing,
    });

    return {
        error: null,
        principal: round(principal),
        monthlyContribution: round(monthlyContribution),
        annualRate,
        years,
        months,
        compoundsPerYear: Number(compoundsPerYear),
        timing,
        monthlyRatePercent: round(monthlyRate * 100, 4),
        effectiveAnnualRatePercent: round((((1 + monthlyRate) ** 12) - 1) * 100, 2),
        ...result,
    };
}

export function calculateNetSalary({
    gross,
    periodsPerYear = 12,
    incomeTaxRate = 0,
    socialSecurityRate = 0,
    otherDeductions = 0,
}) {
    const empty = {
        error: null,
        grossPeriod: null,
        incomeTax: null,
        socialSecurity: null,
        otherDeductions: null,
        totalDeductions: null,
        netPeriod: null,
        grossAnnual: null,
        totalDeductionsAnnual: null,
        netAnnual: null,
        effectiveDeductionRate: null,
    };

    if (!Number.isFinite(gross) || gross === null || gross <= 0) {
        return { ...empty, error: 'El salario bruto debe ser mayor que cero.' };
    }

    const periods = Number(periodsPerYear);

    if (![1, 12, 24, 52].includes(periods)) {
        return { ...empty, error: 'La frecuencia de pago no es válida.' };
    }

    const rates = [
        ['La retención de impuestos', incomeTaxRate],
        ['La seguridad social', socialSecurityRate],
    ];

    for (const [label, rate] of rates) {
        if (!Number.isFinite(rate) || rate === null || rate < 0 || rate > 100) {
            return { ...empty, error: `${label} debe estar entre 0 % y 100 %.` };
        }
    }

    if (!Number.isFinite(otherDeductions) || otherDeductions === null || otherDeductions < 0) {
        return { ...empty, error: 'Las otras deducciones no pueden ser negativas.' };
    }

    const incomeTax = gross * (incomeTaxRate / 100);
    const socialSecurity = gross * (socialSecurityRate / 100);
    const totalDeductions = incomeTax + socialSecurity + otherDeductions;

    if (totalDeductions > gross + 0.0001) {
        return { ...empty, error: 'Las deducciones no pueden superar el salario bruto.' };
    }

    const netPeriod = gross - totalDeductions;

    return {
        error: null,
        grossPeriod: round(gross),
        incomeTax: round(incomeTax),
        socialSecurity: round(socialSecurity),
        otherDeductions: round(otherDeductions),
        totalDeductions: round(totalDeductions),
        netPeriod: round(netPeriod),
        grossAnnual: round(gross * periods),
        totalDeductionsAnnual: round(totalDeductions * periods),
        netAnnual: round(netPeriod * periods),
        effectiveDeductionRate: round((totalDeductions / gross) * 100, 2),
    };
}

export function calculateProfitability({ cost, revenue }) {
    if (!Number.isFinite(cost) || cost === null || cost <= 0) {
        return {
            error: 'El costo o inversión inicial debe ser mayor que cero.',
            profit: null,
            roi: null,
            margin: null,
        };
    }

    if (!Number.isFinite(revenue) || revenue === null || revenue < 0) {
        return {
            error: 'El ingreso o valor final no puede ser negativo.',
            profit: null,
            roi: null,
            margin: null,
        };
    }

    const profit = revenue - cost;
    const roi = (profit / cost) * 100;
    const margin = revenue > 0 ? (profit / revenue) * 100 : null;

    return {
        error: null,
        cost: round(cost),
        revenue: round(revenue),
        profit: round(profit),
        roi: round(roi),
        margin: margin === null ? null : round(margin),
    };
}

export function calculateSavings({ mode = 'project', initial = 0, monthlyContribution = 0, target = 0, annualRate = 0, years }) {
    const empty = {
        error: null,
        mode,
        finalBalance: null,
        totalInvested: null,
        interestEarned: null,
        requiredMonthly: null,
        schedule: [],
    };

    if (!['project', 'goal'].includes(mode)) {
        return { ...empty, error: 'El modo de cálculo no es válido.' };
    }

    if (!Number.isFinite(initial) || initial === null || initial < 0) {
        return { ...empty, error: 'El ahorro inicial no puede ser negativo.' };
    }

    if (!Number.isFinite(annualRate) || annualRate === null || annualRate < 0 || annualRate > 1000) {
        return { ...empty, error: 'La tasa anual debe estar entre 0 % y 1000 %.' };
    }

    if (!Number.isFinite(years) || years === null || years <= 0 || years > 100) {
        return { ...empty, error: 'El plazo debe ser mayor que cero y menor o igual a 100 años.' };
    }

    const months = Math.max(1, Math.round(years * 12));
    const monthlyRate = annualRate / 100 / 12;

    if (mode === 'project') {
        if (!Number.isFinite(monthlyContribution) || monthlyContribution === null || monthlyContribution < 0) {
            return { ...empty, error: 'El ahorro mensual no puede ser negativo.' };
        }

        const result = simulateMonthlyBalance({
            initial,
            monthlyContribution,
            monthlyRate,
            months,
            timing: 'end',
        });

        return {
            error: null,
            mode,
            target: null,
            requiredMonthly: null,
            annualRate,
            years,
            months,
            monthlyRatePercent: round(monthlyRate * 100, 4),
            ...result,
        };
    }

    if (!Number.isFinite(target) || target === null || target <= 0) {
        return { ...empty, error: 'La meta de ahorro debe ser mayor que cero.' };
    }

    let required = 0;

    if (target > initial) {
        if (monthlyRate === 0) {
            required = (target - initial) / months;
        } else {
            const growth = (1 + monthlyRate) ** months;
            const factor = (growth - 1) / monthlyRate;
            required = (target - (initial * growth)) / factor;
        }
    }

    if (!Number.isFinite(required)) {
        return { ...empty, error: 'La combinación de meta, plazo y tasa produce un resultado fuera de rango.' };
    }

    const requiredMonthly = round(Math.max(0, required));
    const result = simulateMonthlyBalance({
        initial,
        monthlyContribution: requiredMonthly,
        monthlyRate,
        months,
        timing: 'end',
    });

    return {
        error: null,
        mode,
        target: round(target),
        requiredMonthly,
        annualRate,
        years,
        months,
        monthlyRatePercent: round(monthlyRate * 100, 4),
        ...result,
    };
}

export function calculateTip({ bill, tipPercent = 15, people = 1, roundUp = false }) {
    const empty = {
        error: null,
        bill: null,
        tip: null,
        total: null,
        tipPerPerson: null,
        totalPerPerson: null,
    };

    if (!Number.isFinite(bill) || bill === null || bill <= 0) {
        return { ...empty, error: 'El monto de la cuenta debe ser mayor que cero.' };
    }

    if (!Number.isFinite(tipPercent) || tipPercent === null || tipPercent < 0 || tipPercent > 100) {
        return { ...empty, error: 'La propina debe estar entre 0 % y 100 %.' };
    }

    if (!Number.isInteger(people) || people < 1 || people > 1000) {
        return { ...empty, error: 'El número de personas debe ser un entero entre 1 y 1000.' };
    }

    let tip = bill * (tipPercent / 100);
    let total = bill + tip;

    if (roundUp) {
        const roundedTotal = Math.ceil(total - 1e-9);
        tip += roundedTotal - total;
        total = roundedTotal;
    }

    return {
        error: null,
        bill: round(bill),
        tip: round(tip),
        total: round(total),
        tipPerPerson: round(tip / people),
        totalPerPerson: round(total / people),
        people,
        tipPercent,
    };
}

export function calculateInflation({ amount, annualRate = 0, years }) {
    const empty = {
        error: null,
        amount: null,
        futureCost: null,
        purchasingPower: null,
        purchasingPowerLoss: null,
        lossPercent: null,
        cumulativeInflationPercent: null,
    };

    if (!Number.isFinite(amount) || amount === null || amount <= 0) {
        return { ...empty, error: 'El monto debe ser mayor que cero.' };
    }

    if (!Number.isFinite(annualRate) || annualRate === null || annualRate <= -100 || annualRate > 1000) {
        return { ...empty, error: 'La inflación anual debe ser mayor que -100 % y menor o igual a 1000 %.' };
    }

    if (!Number.isFinite(years) || years === null || years < 0 || years > 200) {
        return { ...empty, error: 'El plazo debe estar entre 0 y 200 años.' };
    }

    const factor = (1 + (annualRate / 100)) ** years;

    if (!Number.isFinite(factor) || factor <= 0) {
        return { ...empty, error: 'Los parámetros producen un resultado fuera de rango.' };
    }

    const futureCost = amount * factor;
    const purchasingPower = amount / factor;
    const purchasingPowerLoss = amount - purchasingPower;
    const lossPercent = (1 - (1 / factor)) * 100;

    return {
        error: null,
        amount: round(amount),
        annualRate,
        years,
        futureCost: round(futureCost),
        purchasingPower: round(purchasingPower),
        purchasingPowerLoss: round(purchasingPowerLoss),
        lossPercent: round(lossPercent),
        cumulativeInflationPercent: round((factor - 1) * 100),
    };
}
