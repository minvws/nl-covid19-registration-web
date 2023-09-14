import Papa from "papaparse/papaparse.min";

import { normalizeRecord, vaccineCsvNormalizeHeader } from "./normalize";
import { validateBackend, validateRecord, validateRecords } from "./validate";
import { sanitizeRecord } from "./sanitize";
import { getXSRFToken } from "./util";
import stringSimilarity from "string-similarity";
import WebWorker from "web-worker:./encryption-worker";
import __ from "./translate";

const vaccinationRequiredColumns = [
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
];

const vaccinationOptionalColumns = [
    "agb_code",
    "selection_criterion",
    "note",
    "first_name",
    "street_name",
    "prefix_surname",
    "island_code",
    "vaccination_booster",
    // Below are deprecated fields left for backwards compatibility
    "sedula",
    "applicator",
    "applicator_function",
];

const dossierRequiredColumns = [
    "bsn",
    "dossier_id",
    "first_name",
    "prefix_surname",
    "surname",
    "date_of_birth",
    "date_of_vaccination",
    "lot_number",
    "location",
    "health_declaration_notes",
    "vaccine_name",
    "vaccination_number",
    "vaccination_booster",
    "agb_code",
    "responsible_physician",
    "selection_criterion",
    "rivm_opt_in",
    "doctor_opt_in",
];

const dossierOptionalColumns = [
    // Below are deprecated fields left for backwards compatibility
    "applicator_function",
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
    p.innerHTML = message;
    errorElement.replaceChildren(p);
    errorElement.classList.remove("hidden");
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
    if (value == null) {
        // Show loading ellipsis so the user knows the process is ongoing
        explanationElement.classList.add("loading-ellipsis");
    } else {
        explanationElement.classList.remove("loading-ellipsis");
    }
}

export let originalRows = [];
export let validatedRows = [];
export let encryptedRows = [];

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
        setLoading(form, __("Validation in progress"));
        window.addEventListener("chunkValidated", function () {
            setLoading(form, __("Validation in progress"));
        });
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
                    "The selected file could not be parsed. Please check whether it is a valid CSV file with exactly the correct column headers.",
                ),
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
                    ]),
                );
            },
            complete: (results) => {
                originalRows = results.data;

                if (results.errors.length) {
                    const errors = [];
                    results.errors.forEach((error, i) => {
                        if (error.type === "Delimiter") {
                            errors.push({
                                row: 1,
                                key: "",
                                error: __(
                                    "Column headers missing or incorrectly delimited",
                                ),
                            });
                        } else if (error.type === "FieldMismatch") {
                            errors.push({
                                row: i + 2,
                                key: "",
                                error: __(
                                    "Number of columns does not match column headers",
                                ),
                            });
                        }
                    });
                    return reject(new ParseError(errors));
                }

                const columnResult = checkColumns(results.meta.fields, form);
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
                                suggestSimilarColumn(column, form),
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

    let errors = [];
    const rows = data.map((row, i) => {
        // Normalize the input data
        row = normalizeRecord(row);

        if (form["form"].id === "import-dossier-csv") {
            // Manually set these fields so it passes validation.
            row.type = "dossier-csv";
            // We assume the data has already been checked before uploading
            row.checked_bsn = "1"; // String because of encryption
            row.health_declaration = "1"; // String because of encryption
        }

        // Validate the input and collect any validation errors
        const rowErrors = validateRecord(
            row,
            form.vaccineProductNames,
            form.vaccinationBatches,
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

        if (form["form"].id === "import-dossier-csv") {
            // Set type to dossier_vaccination for correct handling in harrie-5
            row.type = "dossier_vaccination";
            row.source = "csv-dossier";
        }

        return row;
    });

    // Only validate backend if there are no frontend errors
    const validRows = rows.filter(
        (row) =>
            !errors.some(
                (error) => String(error.row) === String(row.row_number),
            ),
    );
    // Do extra validation by doing post requests to backend
    const backendErrors = form["unitTest"]
        ? []
        : await chunked(validRows, 0, rows.length, form, validateRows);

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

    // Sort errors ascending
    if (errors.length) {
        errors = errors.sort((a, b) => a.row - b.row);
    }

    // Do extra checks that need the entire csv file (all rows)
    const allErrorRows = validateRecords(rows);
    if (allErrorRows.length) {
        allErrorRows.forEach((error) => {
            errors.unshift(error);
        });
    }

    if (errors.length) {
        throw new ValidationError(errors);
    }
    return rows;
}

const chunkValidatedEvent = new CustomEvent("chunkValidated", {
    detail: {},
});
async function validateRows(rows, form, currentChunks, total) {
    chunkValidatedEvent.detail.currentChunks = currentChunks;
    chunkValidatedEvent.detail.total = total;
    window.dispatchEvent(chunkValidatedEvent);

    return await validateBackend(
        rows,
        {
            agbCode: form.validateAgbCodes,
        },
        form["form"].allow_agb_code.checked,
    );
}

async function importChunk(rows, form, currentChunks) {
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
        if (event.data.type === "rowEncrypted") {
            encryptedRows.push(event.data.row);
            setLoading(
                form,
                __("Data is being encrypted"),
                Math.round((encryptedRows.length / validatedRows.length) * 100),
            );
            return;
        }

        let body;
        if (form.id === "import-vaccination") {
            body = {
                vaccinations: event.data.data,
            };
        } else if (form.id === "import-dossier-csv") {
            body = {
                dossiers: event.data.data,
            };
        }

        setLoading(form, __("Data is being uploaded"));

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
            body: JSON.stringify(body),
        })
            .then((response) => {
                const event = new CustomEvent("importedChunk", {
                    detail: {
                        currentChunks: currentChunks,
                    },
                });
                if (response.status === 403) {
                    resetMessages(form);
                    setError(
                        form,
                        __(
                            "Something went wrong. Please refresh your page and try again.",
                        ),
                    );
                    return;
                } else if (response.status === 422) {
                    // We got a laravel validation error
                    resetMessages(form);
                    response.json().then((data) => {
                        // Tell the progressbar another chunk has been imported
                        event.detail.errors = data.errors;
                        window.dispatchEvent(event);
                    });
                    return;
                } else if (response.status !== 200) {
                    resetMessages(form);
                    setError(form, __("Import failed"));
                    return;
                }
                // Tell the progressbar another chunk has been imported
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
 * @param callback the callback for every chunk, e.g. importChunk
 * @returns errors
 */
async function chunked(rows, currentChunks, total, form, callback) {
    // Grab a 'chunk' of rows
    const chunkedRows = rows.slice(currentChunks, currentChunks + chunksAmount);
    if (!chunkedRows.length) return;

    // Send the chunked rows to the backend
    const errors = await callback(chunkedRows, form, currentChunks, total);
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
            callback,
        );
        if (errors) {
            return errors;
        }
    }
}
/**
 * Does the actual POST request to the backend with the valid data.
 * @param event event
 * @param rows rows
 */
export const importRows = async (event, rows) => {
    event.preventDefault();
    if (!rows || !rows.length) {
        return;
    }

    const form = event.target;

    // Make loading message visible
    resetMessages(form);
    setLoading(form, __("Importing in progress"));

    // Divide and import the rows async
    chunked(rows, 0, rows.length, form, importChunk);

    // The amount of jobs to process (from the amount of rows)
    const importJobs = Math.ceil(rows.length / chunksAmount);
    let currentImportJobs = 0;

    const failedRows = [];
    // Each time a chunk has been imported
    window.addEventListener("importedChunk", function (event) {
        if (event.detail.errors) {
            for (let i in event.detail.errors) {
                const errorIndex = parseInt(i);
                const failedRow = {
                    row_index: event.detail.currentChunks + errorIndex,
                    error_message: event.detail.errors[errorIndex],
                };
                failedRows.push(failedRow);
            }
        }

        currentImportJobs += 1;

        // Check if all jobs have been processed
        if (currentImportJobs === importJobs) {
            resetMessages(form);
            currentImportJobs = 0;

            if (failedRows.length) {
                const failedCsvRows = [];
                for (let failedRow of failedRows) {
                    let row = originalRows[failedRow.row_index];
                    row.error_message = failedRow.error_message;
                    failedCsvRows.push(row);
                }
                const csvData = Papa.unparse(failedCsvRows, {
                    delimiter: ";",
                });

                let a = document.createElement("a");
                let blob = new Blob([csvData], { type: "text/csv" });
                a.href = window.URL.createObjectURL(blob);
                a.download = "failed_rows.csv";
                a.innerText = __("Download");

                setConfirmation(
                    form,
                    __(
                        "The file has been processed. :success_count row(s) have been imported.",
                        {
                            success_count:
                                originalRows.length - failedRows.length,
                        },
                    ) +
                        " " +
                        __(
                            "If there are validation issues, you will receive a notification with a row number and field name.",
                        ),
                );
                for (let failedRow of failedRows) {
                    let row = originalRows[failedRow.row_index];
                    row.error_message = failedRow.error_message;
                    a.innerText += failedRow.error_message + "<br>";
                    failedCsvRows.push(row);
                }
                setError(
                    form,
                    __(
                        ":error_count row(s) have not been imported because of an error. Download the following file and correct these row(s).",
                        { error_count: failedRows.length },
                    ) +
                        "<br>" +
                        a.outerHTML,
                );
            } else {
                setConfirmation(
                    form,
                    __(
                        "The file has been processed. :success_count row(s) have been imported.",
                        {
                            success_count: originalRows.length,
                        },
                    ) +
                        " " +
                        __(
                            "If there are validation issues, you will receive a notification with a row number and field name.",
                        ),
                );
            }
        }
    });
};
/**
 * Check if columns exist based on form
 * @param columns columns to check
 * @param form reference to the form
 */
function checkColumns(columns, form) {
    const validRequiredColumns = [];
    const extraColumnsFound = [];
    let requiredColumns = [];
    let optionalColumns = [];

    if (form["form"].id === "import-vaccination") {
        requiredColumns = vaccinationRequiredColumns;
        optionalColumns = vaccinationOptionalColumns;
    } else if (form["form"].id === "import-dossier-csv") {
        requiredColumns = dossierRequiredColumns;
        optionalColumns = dossierOptionalColumns;
    }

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
            (x) => validRequiredColumns.indexOf(x) === -1,
        ),
        extra: extraColumnsFound,
    };
}
/**
 * Check string silimarity and suggest closest similar column based on form
 * @param column column
 * @param form reference to the form
 */
function suggestSimilarColumn(column, form) {
    let requiredColumns = [];
    let optionalColumns = [];

    if (form["form"].id === "import-vaccination") {
        requiredColumns = vaccinationRequiredColumns;
        optionalColumns = vaccinationOptionalColumns;
    } else if (form["form"].id === "import-dossier-csv") {
        requiredColumns = dossierRequiredColumns;
        optionalColumns = dossierOptionalColumns;
    }

    const result = stringSimilarity.findBestMatch(
        column,
        requiredColumns.concat(optionalColumns),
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
