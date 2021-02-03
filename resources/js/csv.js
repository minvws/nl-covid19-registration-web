import Papa from "papaparse/papaparse.min";

import { normalizeRecord } from "./normalize";
import { validateRecord } from "./validate";
import { sanitizeRecord } from "./sanitize";

const validColumns = [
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
    "agb_code",
    "applicator",
    "applicator_function",
    "selection_criterion",
    "note",
];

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

function isValidColumns(columns) {
    return (
        columns &&
        columns.length === validColumns.length &&
        validColumns.every((column) => columns.indexOf(column) !== -1)
    );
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
