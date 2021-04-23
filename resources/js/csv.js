import Papa from "papaparse/papaparse.min";

import { normalizeRecord } from "./normalize";
import { validateBackend, validateRecord, validateRecords } from "./validate";
import { sanitizeRecord } from "./sanitize";
import { getXSRFToken } from "./util";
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
];

// Amount of chunks the 'chunked' import / validation method will use
const chunksAmount = 1000;

function resetState(form) {
    form.classList = [];
}

function setFailedState(form) {
    form.classList = [];
    form.classList.add("failed");
}

function setServerFailedState(form) {
    form.classList = [];
    form.classList.add("failed-server");
}

function setValidationFailedState(form) {
    form.classList = [];
    form.classList.add("validation-failed");
}

function setSuccessState(form) {
    form.classList = [];
    form.classList.add("success");
}

function setLoadingState(form) {
    form.classList = [];
    form.classList.add("loading");
}

function clearValidationMessages(form) {
    const element = form.querySelector(".validation-errors-message");
    element.querySelector("tbody").innerHTML = "";
}

function setValidationLoadingState(form) {
    form.classList = [];
    form.classList.add("validation-loading");
}

function setLoadingProgress(form, value) {
    form.querySelector("#loading-progress").innerHTML = value;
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
    let importButton = form.querySelector(".import-button");
    formData["form"] = form;

    importButton.disabled = true;
    clearValidationMessages(form);
    resetState(form);

    try {
        setValidationLoadingState(form);
        validatedRows = await parseCsvFile(file, formData);
        resetState(form);
        importButton.disabled = false;
    } catch (error) {
        if (error instanceof ValidationError || error instanceof ParseError) {
            // Find error row template to show validation errors
            setValidationFailedState(form);
            const errorRowTemplate = form.querySelector(".error-row-template");

            // For every error make a new row in the template
            error.errors.forEach(function (error) {
                let newRow = errorRowTemplate.content.cloneNode(true);
                let errorKey = newRow.querySelector(".error_key");
                let errorRowLabel = newRow.querySelector(".error-row");
                let errorMessage = newRow.querySelector(".error-message");
                errorRowLabel.innerHTML = error.row;
                errorKey.innerHTML = error.key;
                errorMessage.innerHTML = error.error;

                // Append new row to the table
                form.querySelector(".validation-errors-message")
                    .querySelector("tbody")
                    .appendChild(newRow);
            });
        } else {
            // Display parse error
            setFailedState(form);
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
                            error: __("Unknown or invalid column"),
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
        setFailedState(form);
    });

    worker.addEventListener("message", (event) => {
        if (event.type === "error") {
            // @TODO: handle error
            setFailedState(form);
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
                    setServerFailedState(form);
                    return;
                }
                // Tell the progressbar another chunk has been imported
                const event = new Event("importedChunk");
                window.dispatchEvent(event);
            })
            .catch((error) => {
                console.error(error);
                setFailedState(form);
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
    setLoadingState(form);

    // Divide and import the rows async
    chunked(rows, 0, rows.length, form, importRows);

    // The amount of jobs to process (from the amount of rows)
    const importJobs = Math.ceil(rows.length / chunksAmount);
    let currentImportJobs = 0;

    // Each time a chunk has been imported
    window.addEventListener("importedChunk", function () {
        currentImportJobs += 1;

        // Set the progress value
        setLoadingProgress(
            form,
            Math.round((currentImportJobs / importJobs) * 100)
        );

        // Check if all jobs have been processed
        if (currentImportJobs === importJobs) {
            setSuccessState(form);
            currentImportJobs = 0;
            setLoadingProgress(form, 0);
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
