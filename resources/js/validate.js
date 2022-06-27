/* global Iodine */
import "@kingshott/iodine";
import { validateAgbCodes } from "./async-validate";
import __ from "./translate";
import { isValidBase32 } from "./base32";
import {
    getHighestAvailableBoosterNumber,
    getHighestAvailableNumber,
    getLowestAvailableBoosterNumber,
    getLowestAvailableNumber,
    isVaccinationBoosterNumber,
    isVaccinationNumber,
} from "./vaccination-numbers";

Iodine.addRule("bsn", (value) => {
    if (!value) return true;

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

export const validTypes = Object.freeze([
    "bsn",
    "zorgnummer",
    "bescas",
    "no-opt-in",
    "sedula",
    "dossier",
    "dossier-manual-input",
    "dossier_vaccination",
    "audit-trail-person",
]);

const yobPattern = /^(19|20)[0-9]{2}$/;
const isYOB = (value) => yobPattern.test(value);

const IsYearBeforeFuture = (value) => {
    return parseInt(value, 10) <= new Date().getFullYear();
};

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

const IsBeforeFuture = (value) => {
    const match = value.match(datePattern);
    if (!match) {
        return false;
    }
    const year = parseInt(match[1]);
    const month = parseInt(match[2]) - 1; // Jan is 0
    const day = parseInt(match[3]); // Jan is 0
    const date = new Date(year, month, day);

    const now = new Date();
    return date <= now;
};

const isBescasLocation = (value) => {
    // AR => Aruba,
    // BO => Bonaire,
    // CU = → Curaçao,
    // SA = → Saba,
    // SE = → St. Eustatius,
    // SM = → St. Maarten
    const bescasIslands = ["AR", "BO", "CU", "SA", "SE", "SM"];
    return bescasIslands.indexOf(value) !== -1;
};

const isIslandCode = (value) => {
    // Aruba => 3001
    // Bonaire =>  3002
    // Curaçao => 3003
    // Saba => 3004
    // St. Eustatius => 3005
    // St. Maarten => 3006
    // Onbekend => 0000
    const islands = ["3001", "3002", "3003", "3004", "3005", "3006", "0000"];
    return islands.indexOf(value) !== -1;
};

const isDateOfBirth = (value) =>
    !value || isYOB(value) || (isDateString(value) && isYOB(value.slice(0, 4)));

const isMinimumNumber = (value, limit) => {
    value = typeof value === "string" ? value.length : value;

    return parseFloat(value) >= limit;
};

const isMaximumNumber = (value, limit) => {
    value = typeof value === "string" ? value.length : value;

    return parseFloat(value) <= limit;
};

Iodine.addRule("year_of_birth", isYOB);
Iodine.addRule("year_before_future", IsYearBeforeFuture);
Iodine.addRule("date_string", isDateString);
Iodine.addRule("date_of_birth", isDateOfBirth);
Iodine.addRule("bescas_location", isBescasLocation);
Iodine.addRule("island_code", isIslandCode);
Iodine.addRule("before_future", IsBeforeFuture);
Iodine.addRule("base32", isValidBase32);
Iodine.addRule("vaccination_number", isVaccinationNumber);
Iodine.addRule("vaccination_booster", isVaccinationBoosterNumber);
Iodine.addRule("minimum_number", isMinimumNumber);
Iodine.addRule("maximum_number", isMaximumNumber);

Iodine.setErrorMessages({
    bsn: __("Please use a valid BSN"),
    island_code: __("Enter a known island code"),
    required: __("This is a required field"),
    numeric: __("Enter a numeric value"),
    minimum: __("Enter at least [PARAM] character"),
    maximum: __("Enter at most [PARAM] characters"),
    minimum_number: __("Enter at least [PARAM] numbers"),
    maximum_number: __("Enter at most [PARAM] numbers"),
    selection_criterion: __("Select one of the provided values"),
    date_string: __("Enter a valid date in YYYY-MM-DD or DD-MM-YYYY format"),
    year_of_birth: __("Enter a valid date of birth in YYYY format"),
    year_before_future: __("Year cannot be in the future"),
    date_of_birth: __("Enter a valid date of birth in YYYY format"),
    date_of_vaccination: __("Enter a valid vaccination date"),
    date_of_vaccination_future: __("Vaccination date cannot be in the future"),
    date_of_vaccination_past: __(
        "Vaccination date cannot be earlier than vaccinations were introduced"
    ),
    date_of_vaccination_year_of_birth: __(
        "Vaccination date cannot be earlier than date of birth"
    ),
    vaccine_name: __("Enter a valid G-standard vaccination name"),
    lot_number: __("Enter a valid lot number"),
    agb_code_incremental: __("Agb code is incremental"),
    bescas_location: __(
        "The provided location is not valid, allowed values are: AR, BO, CU, SA, SE, SM"
    ),
    lot_number_mismatch: __("This lot number does not exist for this vaccine"),
    before_future: __("This date cannot be in the future"),
    lot_number_date_mismatch: __(
        "The date of the vaccination date is before the entry date of this vaccine"
    ),
    base32: __(
        "Valid input includes 0-9 and A-Z. The last character may also be *, ~, $ or =."
    ),
    empty_inspection_request: __(
        "Enter at least one filter in the inspection request form"
    ),
    vaccination_number: __(
        "vaccination_number should be between :min and :max",
        {
            min: getLowestAvailableNumber,
            max: getHighestAvailableNumber,
        }
    ),
    vaccination_booster: __(
        "vaccination_booster should be between :min and :max",
        {
            min: getLowestAvailableBoosterNumber,
            max: getHighestAvailableBoosterNumber,
        }
    ),
});

/**
 * @param {unknown} value
 * @param {string[]} rules
 * @return {false|string}
 */
export const validateOne = (value, rules) => {
    const result = Iodine.is(value, rules);
    if (typeof result === "string") {
        try {
            return Iodine.getErrorMessage(result);
        } catch (error) {
            if (result.includes("in")) {
                return Iodine.getErrorMessage("selection_criterion");
            }
            return "Field is invalid";
        }
    }
    return false; // as in "no errors", allows for simple truthyness check
};

/**
 * Validate entire row (multiple fields)
 *
 * Returns error messages in string or false if valid
 *
 * @param values
 * @param rules
 * @param vaccineProductNames
 * @param vaccinationBatches
 * @param type
 * @return array|false
 */
export const validateMulti = (
    values,
    rules,
    vaccineProductNames,
    vaccinationBatches
) => {
    const errors = [];
    for (const [key, rule] of Object.entries(rules)) {
        const error = validateOne(values[key], rule);
        if (error) {
            errors.push({ key, error });
        }
    }

    // Validate vaccination date using the value from year of vaccination first
    const vaccinationDateError = validateVaccinationDate(
        values["date_of_vaccination"],
        values["date_of_birth"]
    );
    if (vaccinationDateError) {
        errors.push({
            key: "date_of_vaccination",
            error: vaccinationDateError,
        });
    }

    if ("vaccine_name" in rules) {
        if (
            rules["vaccine_name"][0] != "optional" ||
            values["vaccine_name"] != ""
        ) {
            const vaccineNameError = validateVaccineName(
                values["vaccine_name"],
                JSON.parse(vaccineProductNames)
            );
            if (vaccineNameError) {
                errors.push({
                    key: "vaccine_name",
                    error: vaccineNameError,
                });
            }
        }
    }
    if ("lot_number" in rules) {
        if (
            rules["lot_number"][0] != "optional" &&
            values["lot_number"] != ""
        ) {
            if (
                !lotNumberMatchesVaccineName(
                    values["lot_number"],
                    JSON.parse(vaccinationBatches),
                    values["vaccine_name"]
                )
            ) {
                errors.push({
                    key: "lot_number",
                    error: Iodine.getErrorMessage("lot_number_mismatch"),
                });
            } else if (
                !lotNumberEntryDateIsValid(
                    values["lot_number"],
                    JSON.parse(vaccinationBatches),
                    new Date(values["date_of_vaccination"])
                )
            ) {
                errors.push({
                    key: "date_of_vaccination",
                    error: Iodine.getErrorMessage("lot_number_date_mismatch"),
                });
            }
        }
    }
    return errors.length ? errors : false;
};

/**
 * Extra validation for the vaccine product name
 *
 * Returns error message in string or false if valid
 *
 * @param vaccine_name
 * @param vaccine_product_names
 * @return string|false
 */
export const validateVaccineName = (vaccine_name, vaccine_product_names) => {
    const state = vaccine_product_names.indexOf(vaccine_name) != -1;
    if (!state) return Iodine.getErrorMessage("vaccine_name");
    return false;
};

const lotNumberMatchesVaccineName = (lotNumber, batches, vaccineName) => {
    const result = batches.filter((batch) => {
        return (
            vaccineName === batch.product_name && lotNumber === batch.lot_number
        );
    });

    return result.length > 0;
};

const lotNumberEntryDateIsValid = (lotNumber, batches, date) => {
    const result = batches.filter((batch) => {
        const state =
            date >= new Date(batch.entry_date) &&
            lotNumber === batch.lot_number;
        return state;
    });
    return result.length > 0;
};

/**
 * Extra validation for the vaccination date
 *
 * Returns error message in string or false if valid
 *
 * @param date_of_vaccination
 * @param year_of_birth
 * @return string|false
 */
export const validateVaccinationDate = (date_of_vaccination, year_of_birth) => {
    const now = Date.now();
    // Date when the vaccination started in NL
    const nl_vaccination_date = new Date("2020", "8", "1");
    // Convert to dates
    date_of_vaccination = new Date(date_of_vaccination);
    const year_of_vaccination = date_of_vaccination.getFullYear();
    // date_of_vaccination must be before system date
    if (date_of_vaccination > now) {
        return Iodine.getErrorMessage("date_of_vaccination_future");
    }
    // date_of_vaccination must be after year of birth if provided
    if (
        typeof year_of_birth !== "undefined" &&
        year_of_vaccination < year_of_birth
    ) {
        return Iodine.getErrorMessage("date_of_vaccination_year_of_birth");
    }
    // date_of_vaccination must be after the introduction date of all NL vaccines
    if (date_of_vaccination < nl_vaccination_date) {
        return Iodine.getErrorMessage("date_of_vaccination_past");
    }
    return false;
};

/**
 * Extra validation for the vaccination date
 *
 * Returns error message in string or false if valid
 *
 * @param date_of_vaccination
 * @param date_of_vaccination_max_days_old
 * @return string|false
 */
export const validateVaccinationDateAge = (
    date_of_vaccination,
    date_of_vaccination_max_days_old
) => {
    const dateOfVaccination = new Date(date_of_vaccination);
    const dateOfVaccinationMaxDaysOld = date_of_vaccination_max_days_old;

    const now = new Date();
    const maxDaysOldDate = new Date(
        new Date().setDate(now.getDate() - dateOfVaccinationMaxDaysOld)
    );

    if (dateOfVaccination < maxDaysOldDate) {
        return __("Date of vaccination was more than :days days in the past", {
            days: dateOfVaccinationMaxDaysOld,
        });
    }
    return false;
};

/**
 * Check for incremental agb codes
 * Usecase: Users might accidentally click and drag in spreadsheet editors
 * This could cause some fields to be incremental
 * Returns error message object (row: row range, key: agb_code, error: string)
 * or false if valid
 *
 * @param records
 * @return object|false
 */
function validateAgbIncremental(records) {
    const maxIncrementals = 3;
    let currentIncrementals = 0;
    let previousAgbCode = null;
    for (let index = 0; index < records.length; index++) {
        const row = records[index];
        if (!row) continue;
        const agbCode = parseInt(row["agb_code"]);
        if (!agbCode || isNaN(agbCode)) continue;

        // Is the current agbcode incremental compared to the previous one
        if (agbCode - 1 === previousAgbCode) {
            currentIncrementals++;
            if (currentIncrementals > maxIncrementals) {
                return {
                    // Report incremental row range to the user (e.g. 5 - 10)
                    row: `${index - currentIncrementals} - ${index}`,
                    key: "agb_code",
                    error: Iodine.getErrorMessage("agb_code_incremental"),
                };
            }
        }
        previousAgbCode = agbCode;
    }
    return false;
}

// Form validation rules
const baseRules = {
    type: ["required", "in:" + validTypes.join(",")],
    date_of_vaccination: ["required", "date_string"],
    lot_number: ["required"],
    location: ["required", "string", "minimum:1", "maximum:128"],
    vaccine_name: ["required"],
    vaccination_number: ["optional", "vaccination_number"],
    vaccination_booster: ["optional", "vaccination_booster"],
    selection_criterion: ["optional", "in:1,2,3"],
    agb_code: ["optional", "minimum_number:8", "maximum_number:8"],
};

const dossierRules = {
    bsn: ["required", "numeric", "bsn"],
    date_of_birth: ["required", "date_of_birth", "before_future"],
    checked_bsn: ["required"],
    health_declaration: ["required"],
    health_declaration_notes: ["optional"],
    rivm_opt_in: ["optional"],
    date_of_vaccination: ["required", "date_string"],
    vaccination_number: ["optional", "vaccination_number"],
    vaccination_booster: ["optional", "vaccination_booster"],
    selection_criterion: ["optional", "in:1,2,3"],
    agb_code: ["optional", "minimum_number:8", "maximum_number:8"],
    responsible_physician: ["required", "minimum_number:8", "maximum_number:8"],
};

// Apply specific rules depending on the selected registration `type`
const rulesByType = {
    bsn: Object.assign({}, baseRules, {
        bsn: ["required", "numeric", "bsn"],
        surname: ["required", "string"],
        date_of_birth: ["required", "year_of_birth", "year_before_future"],
        location: ["optional", "string", "minimum:1", "maximum:128"],
    }),
    zorgnummer: Object.assign({}, baseRules, {
        zorgnummer: ["required"],
        surname: ["required", "string"],
        date_of_birth: ["required", "year_of_birth", "year_before_future"],
    }),
    "no-opt-in": Object.assign({}, baseRules, {
        date_of_birth: ["optional", "year_of_birth", "year_before_future"],
    }),
    bescas: Object.assign({}, baseRules, {
        location: ["required", "bescas_location"],
        date_of_birth: ["optional", "year_of_birth", "year_before_future"],
    }),
    dossier_vaccination: {
        dossier_id: ["required", "base32", "minimum:6"],
        vaccine_name: ["required"],
        lot_number: ["required"],
        date_of_vaccination: ["required", "date_string"],
    },
    dossier: Object.assign({}, dossierRules, {
        surname: ["optional"],
        location: ["optional"],
    }),
    "dossier-manual-input": Object.assign({}, dossierRules, {
        surname: ["required", "string"],
        location: ["required", "string", "minimum:1", "maximum:128"],
    }),
    audit_trail_person: Object.assign(
        {},
        {
            bsn: ["required", "numeric", "bsn"],
            date_of_birth: ["required", "date_of_birth"],
            surname: ["required"],
        }
    ),
    audit_trail_registrant: Object.assign(
        {},
        {
            registrant: ["required"],
        }
    ),
    sedula: Object.assign({}, baseRules, {
        sedula: ["required", "minimum:9", "maximum:9"],
        date_of_birth: ["required", "year_before_future"],
        first_name: ["required"],
        prefix_surname: ["optional"],
        surname: ["required"],
        island_code: ["required", "island_code"],
        location: ["required"],
        street_name: ["required"],
    }),
    inspection_request: Object.assign(
        {},
        {
            bsn: ["required", "bsn"],
            date_of_birth: ["required", "date_of_birth"],
            reason: ["required", "string"],
        }
    ),
};

/**
 * Check the (normalized) user input against a set of predefined rules, based
 * on the selected `type`.
 *
 * @param record
 * @param vaccineProductNames
 * @param vaccinationBatches
 * @return boolean|string
 */
export const validateRecord = (
    record,
    vaccineProductNames,
    vaccinationBatches
) =>
    validateMulti(
        record,
        rulesByType[record.type] || baseRules,
        vaccineProductNames,
        vaccinationBatches
    );

/**
 * Validate data using backend requests
 *
 * Takes multiple rows as argument to reduce backend calls
 *
 * @param records
 * @param routes
 * @param skipAgbCode
 * @return boolean|string
 */
export const validateBackend = async (records, routes, skipAgbCode = false) => {
    let errors = [];
    if (!skipAgbCode) {
        const agbErrors = await validateAgbCodes(records, routes);
        if (agbErrors) errors = errors.concat(agbErrors.errors);
    }
    return errors;
};

/**
 * Do extra checks that need the entire csv file (all rows/records)
 * Does not get used for normal form submissions, but only when batch importing
 * vaccinations. (see csv.js)
 *
 * @param records
 * @return boolean|string
 */
export const validateRecords = (records) => {
    const errors = [];
    const agbIncrementalError = validateAgbIncremental(records);
    if (agbIncrementalError) errors.push(agbIncrementalError);
    return errors;
};

/**
 * Check whether a field is required for the given registration `type`.
 *
 * @param field
 * @param type
 * @return boolean
 */
export const isRequiredField = (field, type) => {
    const typeRules = rulesByType[type];
    const fieldRules = typeRules && typeRules[field];
    return !!fieldRules && fieldRules.indexOf("required") !== -1;
};
