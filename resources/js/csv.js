import Papa from "papaparse/papaparse.min";

import { normalizeRecord } from "./normalize";
import { validateRecord } from "./validate";
import { sanitizeRecord } from "./sanitize";

/**
 * Parses vaccination registrations form a CSV file.
 * @param file File
 * @return Promise
 */
export const parseCsvFile = (file, form) =>
    new Promise((resolve, reject) => {
        Papa.parse(file, {
            header: true,
            skipEmptyLines: true,
            error: (error) => {
                console.error(error);
                reject(new ParseError());
            },
            complete: (results) => {
                if (
                    results.errors.length ||
                    !isValidColumns(results.meta.fields)
                ) {
                    return reject(new ParseError());
                }
                try {
                    resolve(processCsvData(results.data, file.name, form));
                } catch (error) {
                    reject(error);
                }
            },
        });
    });

/**
 * Normalize, validate and sanitize the CSV rows.
 */
function processCsvData(data, filename, form) {
    if (!data.length) {
        throw new ParseError();
    }

    const errors = [];
    const rows = data.map((row, i) => {
        // Normalize the input data
        row = normalizeRecord(row);
        row["vaccinationBatches"] = form.vaccinationBatches;
        row["vaccineProductNames"] = form.vaccineProductNames;

        // Validate the input and collect any validation errors
        const rowErrors = validateRecord(row);
        if (rowErrors) {
            rowErrors.forEach((error) => {
                errors.push({
                    // Row is offset by 2: one because 0-indexed array and one because csv header
                    row: i + 2,
                    key: error.key,
                    error: error.error,
                });
            });
        }

        // Remove data that should not be sent to harrie-4
        row = sanitizeRecord(row);

        // Add meta-data
        row.source = "csv";
        row.filename = filename || "";
        row.row_number = String(i + 2);

        return row;
    });

    if (errors.length) {
        throw new ValidationError(errors);
    }

    return rows;
}

const requiredColumns = [
    "type",
    "bsn",
    "zorgnummer",
    "surname",
    "date_of_birth",
    "date_of_vaccination",
    "lot_number",
    "location",
    "vaccine_name",
    "vaccination_number",
    "applicator",
    "applicator_function",
];

const optionalColumns = [
    "agb_code",
    "selection_criterion",
    "note",
    "identifier",
    "gender",
];

/**
 * Checks if provided columns are valid
 *
 * Uses validColumns and optionalColumns to determine if columns are valid
 *
 * @param columns array
 * @return boolean
 */
function isValidColumns(columns) {
    const validRequiredColumns = [];
    for (let index = 0; index < columns.length; index++) {
        const column = columns[index];
        // Check if column is part of required columns
        if (requiredColumns.indexOf(column) === -1) {
            // Check if column is part of optionalColumns
            if (optionalColumns.indexOf(column) === -1) return false;
        } else {
            // Found valid required column
            validRequiredColumns.push(column);
        }
    }

    // All required columns should be present in the file
    return requiredColumns.length == validRequiredColumns.length;
}

export class ParseError extends Error {
    constructor() {
        super();
        this.name = "ParseError";
    }
}

export class ValidationError extends Error {
    constructor(errors) {
        super();
        this.name = "ValidationError";
        this.errors = errors;
    }
}
