export const getAvailableNumbers = () => {
    const element = document.querySelector(
        "[data-vaccination-numbers-available]",
    );
    if (!element) return [];
    const numbers = element.dataset.vaccinationNumbersAvailable;
    return numbers && numbers.split(",");
};

export const getLowestAvailableNumber = () => {
    return Math.min.apply(Math, getAvailableNumbers());
};

export const getHighestAvailableNumber = () => {
    return Math.max.apply(Math, getAvailableNumbers());
};

export const getAvailableBoosterNumbers = () => {
    const element = document.querySelector(
        "[data-vaccination-booster-numbers-available]",
    );
    if (!element) return [];
    const numbers = element.dataset.vaccinationBoosterNumbersAvailable;
    return numbers && numbers.split(",");
};

export const getLowestAvailableBoosterNumber = () => {
    return Math.min.apply(Math, getAvailableBoosterNumbers());
};

export const getHighestAvailableBoosterNumber = () => {
    return Math.max.apply(Math, getAvailableBoosterNumbers());
};

export const isVaccinationNumber = (value) =>
    getAvailableNumbers().indexOf(value) !== -1;

export const isVaccinationBoosterNumber = (value) =>
    getAvailableBoosterNumbers().indexOf(value) !== -1;
