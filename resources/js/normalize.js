import { invertCase } from "./util";
import { normalizeBase32 } from "./base32";

const trim = (value) => value.trim();
const replace = (pattern, replacement = "") => {
    const regexp = new RegExp(pattern, "g");
    return (value) => value.replace(regexp, replacement);
};
/**
 * @param {string} value
 * @return {string}
 */
const removeLeadingZeros = (value) => {
    if (/^\d+$/.test(value)) {
        return String(parseInt(value, 10));
    }
    return value;
};

const remove = (pattern) => replace(pattern, "");
const lowerCase = (value) => value.toLowerCase();

const bescasDate = (value) => {
    if (parseInt(value) < 1931) return "1931";
    return value;
};

const date = (value) => {
    const split = value.split(/[-/\\]/);
    if (split.length !== 3) {
        return value;
    }

    // Default format: year, month, day
    let [year, month, day] = split;
    if (year.length == 2) {
        // Convert other format: day, month, year
        let tempDay = day;
        let tempYear = year;
        year = tempDay;
        day = tempYear;
    }

    // Attempt to normalize date
    if (
        !parseInt(year) ||
        year.length !== 4 ||
        !parseInt(month) ||
        month.length > 2 ||
        !parseInt(day) ||
        day.length > 2
    ) {
        // Failed to normalize, pass on to validate.js
        return value;
    }

    // Add leading zero to beginning of number
    if (month.length === 1) {
        month = month.padStart(2, "0");
    }
    if (day.length === 1) {
        day = day.padStart(2, "0");
    }
    return `${year}-${month}-${day}`;
};
const applySubstitutions = (substitutions) => (value) =>
    substitutions[value] !== undefined ? substitutions[value] : value;

export const vaccinationBatches = () => {
    if (document.getElementById("vaccinationBatches")) {
        return JSON.parse(document.getElementById("vaccinationBatches").value);
    }
    return [
        {
            hpk_code: 2924528,
            product_name: "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
        },
    ];
};

let vaccinationHpkNames = {};
for (const item of vaccinationBatches()) {
    vaccinationHpkNames[item.hpk_code] = item.product_name;
}

const rules = {
    type: [
        trim,
        remove("[- ]"),
        lowerCase,
        applySubstitutions({
            znr: "zorgnummer",
            zorgnr: "zorgnummer",
            nooptin: "no-opt-in",
            optout: "no-opt-in",
            dossiermanualinput: "dossier-manual-input",
        }),
    ],
    bsn: [trim, remove(" ")],
    date_of_birth: [trim, date],
    date_of_vaccination: [trim, date],
    selection_criterion: [
        trim,
        lowerCase,
        applySubstitutions({
            medisch: "1",
            beroeps: "2",
            beroep: "2",
            leeftijd: "3",
            leeg: "",
        }),
    ],
    vaccine_name: [
        removeLeadingZeros,
        applySubstitutions(vaccinationHpkNames),
        trim,
        replace(/^(?:"{3})(.*)(?:"{3})$/, "$1"),
    ],
    note: [],
    dossier_id: [normalizeBase32],
    default: [trim],
};

/**
 * Normalize user input to prepare it for validation and encryption. Applies
 * the rules defined above.
 */
export const normalizeField = (field, value) => {
    const fieldRules = rules[field] || rules.default;
    return fieldRules.reduce((result, rule) => rule(result), value);
};

export const normalizeRecord = (record) => {
    if (record["type"] === "bescas") {
        record["date_of_birth"] = bescasDate(record["date_of_birth"]);
    }

    return Object.keys(record).reduce((result, key) => {
        result[key] = normalizeField(key, record[key]);
        return result;
    }, {});
};

// NB: won't work with utf8 keys, but those are unlikely to be used
const capitalizedJsonKeyPattern = /"[A-Z]+[^"]*"\s*:/;

/**
 * @param {string} input
 * @return {string}
 */
export const normalizeQrJson = (input) =>
    capitalizedJsonKeyPattern.test(input) ? invertCase(input) : input;
