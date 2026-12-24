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
} from './finance-utils.js';

const formatters = {
    money(value) {
        return formatMoney(value);
    },

    num(value, maxDecimals = 2) {
        return formatDecimal(value, maxDecimals);
    },

    percent(value) {
        return formatPercent(value);
    },
};

function parseOptional(value, fallback = 0) {
    const parsed = parseFinanceNumber(value);

    return parsed === null ? fallback : parsed;
}

export function loanCalculator() {
    return {
        ...formatters,
        principal: '10.000',
        annualRate: '12',
        term: '24',
        termUnit: 'months',

        get months() {
            const term = parseFinanceNumber(this.term);

            if (term === null || term <= 0) {
                return 0;
            }

            return Math.round(this.termUnit === 'years' ? term * 12 : term);
        },

        get result() {
            return calculateLoan({
                principal: parseFinanceNumber(this.principal),
                annualRate: parseOptional(this.annualRate, 0),
                months: this.months,
            });
        },

        loadExample() {
            this.principal = '10.000';
            this.annualRate = '12';
            this.term = '24';
            this.termUnit = 'months';
        },

        clear() {
            this.principal = '';
            this.annualRate = '';
            this.term = '';
            this.termUnit = 'months';
        },
    };
}

export function compoundInterestCalculator() {
    return {
        ...formatters,
        principal: '1.000',
        monthlyContribution: '100',
        annualRate: '8',
        years: '10',
        compoundsPerYear: '12',
        timing: 'end',

        get result() {
            return calculateCompoundInterest({
                principal: parseOptional(this.principal, 0),
                monthlyContribution: parseOptional(this.monthlyContribution, 0),
                annualRate: parseOptional(this.annualRate, 0),
                years: parseFinanceNumber(this.years),
                compoundsPerYear: Number(this.compoundsPerYear),
                timing: this.timing,
            });
        },

        loadExample() {
            this.principal = '1.000';
            this.monthlyContribution = '100';
            this.annualRate = '8';
            this.years = '10';
            this.compoundsPerYear = '12';
            this.timing = 'end';
        },

        clear() {
            this.principal = '';
            this.monthlyContribution = '';
            this.annualRate = '';
            this.years = '';
            this.compoundsPerYear = '12';
            this.timing = 'end';
        },
    };
}

export function netSalaryCalculator() {
    return {
        ...formatters,
        gross: '2.000',
        periodsPerYear: '12',
        incomeTaxRate: '10',
        socialSecurityRate: '5',
        otherDeductions: '100',

        get result() {
            return calculateNetSalary({
                gross: parseFinanceNumber(this.gross),
                periodsPerYear: Number(this.periodsPerYear),
                incomeTaxRate: parseOptional(this.incomeTaxRate, 0),
                socialSecurityRate: parseOptional(this.socialSecurityRate, 0),
                otherDeductions: parseOptional(this.otherDeductions, 0),
            });
        },

        loadExample() {
            this.gross = '2.000';
            this.periodsPerYear = '12';
            this.incomeTaxRate = '10';
            this.socialSecurityRate = '5';
            this.otherDeductions = '100';
        },

        clear() {
            this.gross = '';
            this.periodsPerYear = '12';
            this.incomeTaxRate = '';
            this.socialSecurityRate = '';
            this.otherDeductions = '';
        },
    };
}

export function installmentCalculator() {
    return {
        ...formatters,
        total: '12.000',
        downPayment: '2.000',
        installments: '10',
        annualRate: '0',

        get result() {
            return calculateInstallments({
                total: parseFinanceNumber(this.total),
                downPayment: parseOptional(this.downPayment, 0),
                installments: Math.round(parseOptional(this.installments, 0)),
                annualRate: parseOptional(this.annualRate, 0),
            });
        },

        loadExample() {
            this.total = '12.000';
            this.downPayment = '2.000';
            this.installments = '10';
            this.annualRate = '0';
        },

        clear() {
            this.total = '';
            this.downPayment = '';
            this.installments = '12';
            this.annualRate = '';
        },
    };
}

export function profitabilityCalculator() {
    return {
        ...formatters,
        cost: '1.000',
        revenue: '1.500',

        get result() {
            return calculateProfitability({
                cost: parseFinanceNumber(this.cost),
                revenue: parseFinanceNumber(this.revenue),
            });
        },

        loadExample() {
            this.cost = '1.000';
            this.revenue = '1.500';
        },

        clear() {
            this.cost = '';
            this.revenue = '';
        },
    };
}

export function savingsCalculator() {
    return {
        ...formatters,
        mode: 'project',
        initial: '1.000',
        monthlyContribution: '200',
        target: '10.000',
        annualRate: '6',
        years: '5',

        get result() {
            return calculateSavings({
                mode: this.mode,
                initial: parseOptional(this.initial, 0),
                monthlyContribution: parseOptional(this.monthlyContribution, 0),
                target: parseOptional(this.target, 0),
                annualRate: parseOptional(this.annualRate, 0),
                years: parseFinanceNumber(this.years),
            });
        },

        loadExample() {
            this.mode = 'project';
            this.initial = '1.000';
            this.monthlyContribution = '200';
            this.target = '10.000';
            this.annualRate = '6';
            this.years = '5';
        },

        clear() {
            this.mode = 'project';
            this.initial = '';
            this.monthlyContribution = '';
            this.target = '';
            this.annualRate = '';
            this.years = '';
        },
    };
}

export function tipCalculator() {
    return {
        ...formatters,
        bill: '100',
        tipPercent: '15',
        people: '2',
        roundUp: false,

        get result() {
            return calculateTip({
                bill: parseFinanceNumber(this.bill),
                tipPercent: parseOptional(this.tipPercent, 0),
                people: Math.round(parseOptional(this.people, 0)),
                roundUp: this.roundUp,
            });
        },

        setTip(value) {
            this.tipPercent = String(value);
        },

        loadExample() {
            this.bill = '100';
            this.tipPercent = '15';
            this.people = '2';
            this.roundUp = false;
        },

        clear() {
            this.bill = '';
            this.tipPercent = '15';
            this.people = '2';
            this.roundUp = false;
        },
    };
}

export function inflationCalculator() {
    return {
        ...formatters,
        amount: '1.000',
        annualRate: '5',
        years: '3',

        get result() {
            return calculateInflation({
                amount: parseFinanceNumber(this.amount),
                annualRate: parseOptional(this.annualRate, 0),
                years: parseFinanceNumber(this.years),
            });
        },

        loadExample() {
            this.amount = '1.000';
            this.annualRate = '5';
            this.years = '3';
        },

        clear() {
            this.amount = '';
            this.annualRate = '';
            this.years = '';
        },
    };
}
