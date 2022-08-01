import { invertCase } from "./util";
import { normalizeBase32 } from "./base32";

const vaccinationBoosterPattern = /^BS(\d+)$/i;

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

export const date = (value) => {
    if (typeof value !== "string") {
        return value;
    }

    const split = value.split(/[-/\\]/);
    if (split.length !== 3) {
        return value;
    }

    // Default format: year, month, day
    let [year, month, day] = split;
    if (year.length <= 2) {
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
    // Clone to avoid mutating input
    const result = Object.assign({}, record);

    // Conditionally normalize birth of date for bescas
    if (result["type"] === "bescas") {
        result["date_of_birth"] = bescasDate(result["date_of_birth"]);
    }

    // Derive vaccination_booster from vaccination_number, if necessary
    const booster =
        typeof result.vaccination_number === "string" &&
        result.vaccination_number.match(vaccinationBoosterPattern);
    if (booster) {
        delete result.vaccination_number;
        result.vaccination_booster = String(parseInt(booster[1], 10));
    }

    // Apply other normalization rules
    for (const key of Object.keys(result)) {
        result[key] = normalizeField(key, result[key]);
    }

    return result;
};

// NB: won't work with utf8 keys, but those are unlikely to be used
const capitalizedJsonKeyPattern = /"[A-Z]+[^"]*"\s*:/;

/**
 * @param {string} input
 * @return {string}
 */
export const normalizeQrJson = (input) =>
    capitalizedJsonKeyPattern.test(input) ? invertCase(input) : input;

export const neutralizeString = (string) => {
    return [trim, lowerCase, remove("[ -_]")].reduce(
        (result, rule) => rule(result),
        string
    );
};

/**
 * Make sure to use unique keys and aliases
 */
export const vaccineCsvHeaderMapping = {
    source: {
        aliases: ["bron"],
    },
    type: { aliases: [] },
    bsn: {
        aliases: ["burger_service_nummer", "ssn", "social_security_number"],
    },
    zorgnummer: {
        aliases: ["healthcare_number"],
    },
    surname: {
        aliases: ["last_name", "achternaam"],
    },
    date_of_birth: {
        aliases: ["year_of_birth", "geboortedatum", "geboortejaar"],
    },
    date_of_vaccination: {
        aliases: ["vaccinatie_datum", "datum_toediening"],
    },
    lot_number: {
        aliases: ["lot_nummer", "batch_nummer"],
    },
    location: {
        aliases: ["locatie", "woonplaats"],
    },
    note: {
        aliases: ["notitie"],
    },
    vaccine_name: {
        aliases: ["vaccin_naam", "naam_vaccin"],
    },
    vaccination_number: {
        aliases: ["vaccinatie_nummer"],
    },
    vaccination_booster: {
        aliases: ["vaccinatie_booster"],
    },
    agb_code: {
        aliases: [],
    },
    applicator: {
        aliases: ["toediener"],
    },
    applicator_function: {
        aliases: ["functie_toediener"],
    },
    selection_criterion: {
        aliases: ["selectie_criterium"],
    },
    row_number: {
        aliases: ["rij_nummer"],
    },
    filename: {
        aliases: ["bestandsnaam"],
    },
    gender: {
        aliases: ["geslacht"],
    },
    identifier: {
        aliases: [],
    },
    first_name: {
        aliases: ["voornaam"],
    },
    sedula: {
        aliases: [],
    },
    prefix_surname: {
        aliases: ["voorvoegsel_achternaam"],
    },
    island_code: {
        aliases: ["eiland_code"],
    },
    street_name: {
        aliases: ["straatnaam"],
    },
    dossier_id: {
        aliases: [],
    },
};

export const vaccineCsvNormalizeHeader = (header) => {
    const neutralizedHeader = neutralizeString(header);

    // First lets look for the obvious header names
    for (const key of Object.keys(vaccineCsvHeaderMapping)) {
        if (neutralizedHeader === neutralizeString(key)) {
            // Found the header in keys
            return key;
        }
    }

    // Check for aliases
    for (const [key, obj] of Object.entries(vaccineCsvHeaderMapping)) {
        if (obj.aliases) {
            for (const alias of obj.aliases) {
                if (neutralizedHeader === neutralizeString(alias)) {
                    // Found alias, return the correct key
                    return key;
                }
            }
        }
    }

    return header;
};
