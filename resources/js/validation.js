/* global Iodine */
import "@kingshott/iodine";

Iodine.addRule("bsn", (value) => {
    let char_count = value.length;
    let sum = 0;
    for (let i = 1; i < 10; i++) {
        let amount = value.charAt(i - 1);
        if (i === 9) {
            sum -= amount * (10 - i);
        } else {
            sum += amount * (10 - i);
        }
    }
    return sum % 11 === 0 && char_count === 9;
});

const yobPattern = /^(19|20)[0-9]{2}$/;
Iodine.addRule(
    "year_of_birth",
    (value) =>
        yobPattern.test(value) &&
        parseInt(value, 10) <= new Date().getFullYear()
);

Iodine.setErrorMessages({
    bsn: "Voer een geldig BSN in",
    required: "Dit is een verplicht veld",
    numeric: "Voer een numerische waarde in",
    minimum: "Voer minimaal [PARAM] tekens in",
    maximum: "Voer maximaal [PARAM] tekens in",
    in: "Kies één van de voorgeschreven waarden",
    year_of_birth: "Voer een geldig geboortejaar in",
});

export const validateField = (value, rules) => {
    const result = Iodine.is(value, rules);
    return result === true ? false : Iodine.getErrorMessage(result);
};

export const validateForm = (values, rules) => {
    const errors = [];
    for (const [key, value] of Object.entries(values)) {
        const error = validateField(value, rules[key]);
        if (error) {
            errors.push({ key, error });
        }
    }
    return errors.length ? errors : false;
};
