import { basicCalculator, scientificCalculator } from './calculator-ui.js';

document.addEventListener('alpine:init', () => {
    if (!window.Alpine || window.Alpine._herramientasyaCalculatorsRegistered) {
        return;
    }

    window.Alpine._herramientasyaCalculatorsRegistered = true;
    window.Alpine.data('basicCalculator', basicCalculator);
    window.Alpine.data('scientificCalculator', scientificCalculator);
});
