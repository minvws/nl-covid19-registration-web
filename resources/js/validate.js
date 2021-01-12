/* global Iodine */
import "@kingshott/iodine";

Iodine.addRule("bsn", (value) => {
    let max_bsn_length = 9;
    let min_bsn_length = 8;
    let char_count = value.length;
    if (char_count < max_bsn_length) {
        value = "0".repeat(max_bsn_length - char_count) + value;
    }
    let sum = 0;
    for (let i = 1; i <= max_bsn_length; i++) {
        let amount = value.charAt(i - 1);
        if (i === 9) {
            sum -= amount * (10 - i);
        } else {
            sum += amount * (10 - i);
        }
    }
    return (
        sum % 11 === 0 &&
        char_count >= min_bsn_length &&
        char_count <= max_bsn_length
    );
});

Iodine.addRule("vaccine_name", (value) => {
    // TODO: get value dynamically from config/vaccines.php
    let vaccinations = [
        "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
        "COVID-19 VACCIN MODERNA INJVLST 0,5ML",
    ];
    return vaccinations.indexOf(value) != -1;
});

const yobPattern = /^(19|20)[0-9]{2}$/;
const isYOB = (value) =>
    yobPattern.test(value) && parseInt(value, 10) <= new Date().getFullYear();

const datePattern = /^(\d{4})-(\d{2})-(\d{2})$/;
const isDateString = (value) => {
    const match = value.match(datePattern);
    if (!match) {
        return false;
    }
    const year = parseInt(match[1]);
    const month = parseInt(match[2]) - 1; // Jan is 0
    const day = parseInt(match[3]); // Jan is 0
    const date = new Date(year, month, day);

    return (
        !isNaN(date.getTime()) &&
        year === date.getFullYear() &&
        month === date.getMonth() &&
        day === date.getDate()
    );
};

const isDateOfBirth = (value) =>
    isYOB(value) || (isDateString(value) && isYOB(value.slice(0, 4)));

Iodine.addRule("year_of_birth", isYOB);
Iodine.addRule("date_string", isDateString);
Iodine.addRule("date_of_birth", isDateOfBirth);

Iodine.setErrorMessages({
    bsn: "Voer een geldig BSN in",
    required: "Dit is een verplicht veld",
    numeric: "Voer een numerische waarde in",
    minimum: "Voer minimaal [PARAM] tekens in",
    maximum: "Voer maximaal [PARAM] tekens in",
    in: "Kies één van de voorgeschreven waarden",
    year_of_birth: "Voer een geldig geboortejaar in, in de vorm YYYY",
    date_string: "Voer een geldige datum in, in de vorm YYYY-MM-DD",
    date_of_birth: "Voer een geldige geboortedatum of geboortejaar in",
    vaccine_name: "Voer een geldige G-Standaard vaccin-naam in",
});

export const validateOne = (value, rules) => {
    const result = Iodine.is(value, rules);
    if (typeof result === "string") {
        return Iodine.getErrorMessage(result);
    }
    return false; // as in "no errors", allows for simple truthyness check
};

export const validateMulti = (values, rules) => {
    const errors = [];
    for (const [key, rule] of Object.entries(rules)) {
        const error = validateOne(values[key], rule);
        if (error) {
            errors.push({ key, error });
        }
    }
    return errors.length ? errors : false;
};

// Form validation rules
const baseRules = {
    type: ["required", "in:bsn,zorgnummer,no-opt-in"],
    date_of_vaccination: ["required", "date_string"],
    lot_number: ["required"],
    location: ["required", "string", "minimum:1", "maximum:128"],
    vaccine_name: ["required", "vaccine_name"],
    vaccination_number: ["required", "in:1,2"],
    selection_criterion: ["optional", "in:1,2,3"],
};

// Apply specific rules depending on the selected registration `type`
const rulesByType = {
    bsn: Object.assign({}, baseRules, {
        bsn: ["required", "numeric", "bsn"],
        surname: ["required", "string"],
        date_of_birth: ["required", "date_of_birth"],
    }),
    zorgnummer: Object.assign({}, baseRules, {
        zorgnummer: ["required"],
        surname: ["required", "string"],
        date_of_birth: ["required", "date_of_birth"],
    }),
    "no-opt-in": Object.assign({}, baseRules, {
        date_of_birth: ["optional", "year_of_birth"],
    }),
};

/**
 * Check the (normalized) user input against a set of predefined rules, based
 * on the selected `type`.
 * @param record
 * @return boolean|string
 */
export const validateRecord = (record) =>
    validateMulti(record, rulesByType[record.type] || baseRules);
