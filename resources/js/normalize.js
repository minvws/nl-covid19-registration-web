const trim = (value) => value.trim();
const replace = (pattern, replacement = "") => {
    const regexp = new RegExp(pattern, "g");
    return (value) => value.replace(regexp, replacement);
};
const remove = (pattern) => replace(pattern, "");
const lowerCase = (value) => value.toLowerCase();
const date = (value) => {
    const split = value.split(/[-/\\]/);
    if (split.length !== 3) {
        return value;
    }
    let [y, m, d] = split;
    if (
        !parseInt(y) ||
        y.length !== 4 ||
        !parseInt(m) ||
        m.length > 2 ||
        !parseInt(d) ||
        d.length > 2
    ) {
        return value;
    }
    if (m.length === 1) {
        m = "0" + m;
    }
    if (d.length === 1) {
        d = "0" + d;
    }
    return `${y}-${m}-${d}`;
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
        applySubstitutions(vaccinationHpkNames),
        trim,
        replace(/^(?:"{3})(.*)(?:"{3})$/, "$1"),
    ],
    note: [],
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

export const normalizeRecord = (record) =>
    Object.keys(record).reduce((result, key) => {
        result[key] = normalizeField(key, record[key]);
        return result;
    }, {});
