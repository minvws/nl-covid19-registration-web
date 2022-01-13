import Papa from "papaparse/papaparse.min";

import { vaccineCsvNormalizeHeader, normalizeRecord } from "./normalize";
import { validateBackend, validateRecord, validateRecords } from "./validate";
import { sanitizeRecord } from "./sanitize";
import { getXSRFToken } from "./util";
import stringSimilarity from "string-similarity";
import WebWorker from "web-worker:./encryption-worker";
import __ from "./translate";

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
    "sedula",
    "first_name",
    "street_name",
    "prefix_surname",
    "island_code",
    "vaccination_booster",
];

// Amount of chunks the 'chunked' import / validation method will use
const chunksAmount = 1000;

function resetMessages(form) {
    form.querySelector("#csv-error").classList.add("hidden");
    form.querySelector("#csv-explanation").classList.add("hidden");
    form.querySelector("#csv-confirmation").classList.add("hidden");
}

function setError(form, message) {
    const errorElement = form.querySelector("#csv-error");
    const p = document.createElement("p");
    p.innerText = message;
    errorElement.replaceChildren(p);
    errorElement.classList.remove("hidden");
}

function setExplanation(form, message) {
    const explanationElement = form.querySelector("#csv-explanation");
    explanationElement.innerText = message;
    explanationElement.classList.remove("hidden");
}

function setConfirmation(form, message) {
    const confirmationElement = form.querySelector("#csv-confirmation");
    confirmationElement.innerText = message;
    confirmationElement.classList.remove("hidden");
}

function setValidationErrors(form, errors) {
    const errorElement = form.querySelector("#csv-error");
    const tableTemplate = form.querySelector("#error-table-template");
    const rowTemplate = form.querySelector("#error-row-template");

    const table = tableTemplate.content.cloneNode(true);
    const tbody = table.querySelector("tbody");

    for (const error of errors) {
        const tr = rowTemplate.content.cloneNode(true);
        for (const field of ["row", "key", "error"]) {
            const td = document.createElement("td");
            td.innerText = error[field];
            tr.appendChild(td);
        }
        tbody.appendChild(tr);
    }

    errorElement.classList.remove("hidden");
    errorElement.replaceChildren(table);
}

function setLoading(form, message, value) {
    const explanationElement = form.querySelector("#csv-explanation");
    explanationElement.innerText =
        value == null ? message : message + ": " + value + "%";
    explanationElement.classList.remove("hidden");
}

export let validatedRows = [];

/**
 * Adds event listeners for csv file upload
 * and displays validation errors in the view
 * @param event event
 * @param formData formData object
 */
export const onCsvUpload = async (event, formData) => {
    const file = event.target.files[0];
    const form = event.target.closest("form");
    let importButton = form.querySelector("button");
    formData["form"] = form;

    importButton.disabled = true;
    resetMessages(form);

    try {
        setExplanation(form, __("Validation in progress"));
        validatedRows = await parseCsvFile(file, formData);
        importButton.disabled = false;
        resetMessages(form);
    } catch (error) {
        resetMessages(form);
        if (error instanceof ValidationError || error instanceof ParseError) {
            setValidationErrors(form, error.errors);
        } else {
            setError(
                form,
                __(
                    "The selected file could not be parsed. Please check whether it is a valid CSV file with exactly the correct column headers."
                )
            );
        }
    }
};
/**
 * Parses vaccination registrations form a CSV file.
 * This method is public for unit test reasons
 * @param file file
 * @param form form
 * @return Promise
 */
export const parseCsvFile = async (file, form) => {
    return new Promise((resolve, reject) => {
        Papa.parse(file, {
            header: true,
            transformHeader: (columnHeader) => {
                return vaccineCsvNormalizeHeader(columnHeader);
            },
            skipEmptyLines: true,
            error: (error) => {
                console.error("Error reading CSV file", error);
                reject(
                    new ParseError([
                        {
                            row: "",
                            key: "",
                            error: __("The file could not be read"),
                        },
                    ])
                );
            },
            complete: (results) => {
                if (results.errors.length) {
                    const errors = [];
                    results.errors.forEach((error, i) => {
                        if (error.type === "Delimiter") {
                            errors.push({
                                row: 1,
                                key: "",
                                error: __(
                                    "Column headers missing or incorrectly delimited"
                                ),
                            });
                        } else if (error.type === "FieldMismatch") {
                            errors.push({
                                row: i + 2,
                                key: "",
                                error: __(
                                    "Number of columns does not match column headers"
                                ),
                            });
                        }
                    });
                    return reject(new ParseError(errors));
                }

                const columnResult = checkColumns(results.meta.fields);
                if (!columnResult.valid) {
                    const errors = [];
                    columnResult.missing.forEach((column) => {
                        errors.push({
                            row: 1,
                            key: column,
                            error: __("Missing column"),
                        });
                    });
                    columnResult.extra.forEach((column) => {
                        errors.push({
                            row: 1,
                            key: column,
                            error:
                                __("Unknown or invalid column") +
                                suggestSimilarColumn(column),
                        });
                    });
                    return reject(new ParseError(errors));
                }

                try {
                    resolve(processCsvData(results.data, file.name, form));
                } catch (error) {
                    reject(error);
                }
            },
        });
    });
};

/**
 * Normalize, validate and sanitize the CSV rows.
 * @param data csv file data
 * @param filename filename
 * @param form reference to the form
 * @return array
 */
async function processCsvData(data, filename, form) {
    if (!data.length) {
        throw new ParseError();
    }

    const errors = [];
    const rows = data.map((row, i) => {
        // Normalize the input data
        row = normalizeRecord(row);

        // Validate the input and collect any validation errors
        const rowErrors = validateRecord(
            row,
            form.vaccineProductNames,
            form.vaccinationBatches
        );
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

    // Do extra validation by doing post requests to backend
    const backendErrors = form["unitTest"]
        ? []
        : await chunked(rows, 0, rows.length, form, validateRows);

    if (backendErrors) {
        for (let index = 0; index < backendErrors.length; index++) {
            const backendError = backendErrors[index];
            // If vaccination_booster was derived from vaccination_number,
            // report the error on that column instead
            if (backendError.key === "vaccination_booster") {
                const row = rows.length && rows[backendError.row - 2];
                if (row && row.vaccination_booster) {
                    backendError.key = "vaccination_number";
                }
            }
            errors.push({
                row: backendError.row,
                key: backendError.key,
                error: backendError.error,
            });
        }
    }

    // Do extra checks that need the entire csv file (all rows)
    const allErrorRows = validateRecords(rows);
    if (allErrorRows.length) {
        allErrorRows.forEach((error) => {
            errors.push(error);
        });
    }

    if (errors.length) {
        throw new ValidationError(errors);
    }
    return rows;
}

async function validateRows(rows, form) {
    return await validateBackend(
        rows,
        {
            agbCode: form.validateAgbCodes,
        },
        form["form"].allow_agb_code.checked
    );
}

async function importRows(rows, form) {
    const pubkey = form.pubkey.value;
    const route = form.action;
    const token = getXSRFToken();

    const worker = new WebWorker();
    worker.addEventListener("error", () => {
        // @TODO log error ?
        resetMessages(form);
        setError(form, __("Import failed"));
    });

    worker.addEventListener("message", (event) => {
        if (event.type === "error") {
            // @TODO: handle error
            resetMessages(form);
            setError(form, __("Import failed"));
            return;
        }

        // event.type === "success"
        fetch(route, {
            credentials: "same-origin",
            headers: token
                ? {
                      "Content-Type": "application/json",
                      "X-Requested-With": "XMLHttpRequest",
                      "X-XSRF-TOKEN": getXSRFToken(),
                  }
                : {
                      "Content-Type": "application/json",
                      "X-Requested-With": "XMLHttpRequest",
                  },
            method: "POST",
            body: JSON.stringify({
                vaccinations: event.data.data,
            }),
        })
            .then((response) => {
                if (response.status != 200) {
                    resetMessages(form);
                    setError(form, __("Import failed"));
                    return;
                }
                // Tell the progressbar another chunk has been imported
                const event = new Event("importedChunk");
                window.dispatchEvent(event);
            })
            .catch((error) => {
                console.error(error);
                resetMessages(form);
                setError(form, __("Import failed"));
            });
    });

    worker.postMessage({
        rows: rows,
        key: pubkey,
    });
}

/**
 * Chunked process rows
 * Divides rows up in 'chunks' and calls callback on every 'chunk'
 *
 * @param rows all rows
 * @param currentChunks the current amount of chunks the method is processing
 * @param total total amount of rows
 * @param form
 * @param callback the callback for every chunk, e.g. importRows
 * @returns errors
 */
async function chunked(rows, currentChunks, total, form, callback) {
    // Grab a 'chunk' of rows
    const chunkedRows = rows.slice(currentChunks, currentChunks + chunksAmount);
    if (!chunkedRows.length) return;

    // Send the chunked rows to the backend
    const errors = await callback(chunkedRows, form);
    if (errors !== undefined && errors.length) {
        errors.forEach((error) => {
            // Correct the row number, offset it for the current chunk
            // Row is offset by 2: one because 0-indexed array and one because csv header
            error.row += currentChunks + 2;
        });
        return errors;
    }

    // Check if we have reached the end yet
    if (currentChunks <= total) {
        // Validate the next chunk
        const errors = await chunked(
            rows,
            currentChunks + chunksAmount,
            total,
            form,
            callback
        );
        if (errors) {
            return errors;
        }
    }
}
/**
 * Import and register vaccination.
 * Does the actual POST request to the backend with the valid vaccination data.
 * @param event event
 * @param rows rows
 */
export const importRegisterVaccination = async (event, rows) => {
    event.preventDefault();
    if (!rows || !rows.length) {
        return;
    }

    const form = event.target;

    // Make loading message visible
    resetMessages(form);
    setLoading(form, __("Importing in progress"), 0);

    // Divide and import the rows async
    chunked(rows, 0, rows.length, form, importRows);

    // The amount of jobs to process (from the amount of rows)
    const importJobs = Math.ceil(rows.length / chunksAmount);
    let currentImportJobs = 0;

    // Each time a chunk has been imported
    window.addEventListener("importedChunk", function () {
        currentImportJobs += 1;

        // Set the progress value
        setLoading(
            form,
            __("Importing in progress"),
            Math.round((currentImportJobs / importJobs) * 100)
        );

        // Check if all jobs have been processed
        if (currentImportJobs === importJobs) {
            resetMessages(form);
            setConfirmation(form, __("Import successful"));
            currentImportJobs = 0;
        }
    });
};

function checkColumns(columns) {
    const validRequiredColumns = [];
    const extraColumnsFound = [];

    for (let index = 0; index < columns.length; index++) {
        const column = columns[index];
        // Check if column is required, optional, or invalid
        if (requiredColumns.indexOf(column) !== -1) {
            // Found valid required column
            validRequiredColumns.push(column);
        } else if (optionalColumns.indexOf(column) === -1) {
            // Found invalid extra column
            extraColumnsFound.push(column);
        }
    }

    // All required columns should be present in the file
    return {
        valid:
            requiredColumns.length === validRequiredColumns.length &&
            extraColumnsFound.length === 0,
        missing: requiredColumns.filter(
            (x) => validRequiredColumns.indexOf(x) === -1
        ),
        extra: extraColumnsFound,
    };
}

function suggestSimilarColumn(column) {
    const result = stringSimilarity.findBestMatch(
        column,
        requiredColumns.concat(optionalColumns)
    );

    // Anything under 0.7 should not be considered similar, to avoid wrong suggestion
    return result.bestMatch.rating > 0.7
        ? __("– did you mean :bestMatch?", {
              bestMatch: result.bestMatch.target,
          })
        : "";
}

export class ParseError extends Error {
    constructor(errors) {
        super();
        this.name = "ParseError";
        this.errors = errors;
    }
}

export class ValidationError extends Error {
    constructor(errors) {
        super();
        this.name = "ValidationError";
        this.errors = errors;
    }
}

export class EncryptionError extends Error {
    constructor() {
        super();
        this.name = "EncryptionError";
    }
}
