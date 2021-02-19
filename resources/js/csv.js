import Papa from "papaparse/papaparse.min";

import { normalizeRecord } from "./normalize";
import { validateBackend, validateRecord, validateRecords } from "./validate";
import { sanitizeRecord } from "./sanitize";
import { getXSRFToken } from "./util";
import { parsePubkey, encryptValue, encryptedFields } from "./encryption";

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

function resetState(form) {
    form.classList = [];
}

function setFailedState(form) {
    form.classList = [];
    form.classList.add("failed");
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
        const rows = await parseCsvFile(file, formData);
        importButton.disabled = false;
        // Add event listener to submit button
        form.addEventListener(
            "submit",
            function (event) {
                importRegisterVaccination(event, rows);
                importButton.disabled = true;
            }.bind(rows)
        );
    } catch (error) {
        if (error.name == "ValidationError") {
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
    const backendErrors = form["unitTest"]
        ? []
        : await validateBackend(rows, { agbCode: "/vaccinations/validate" });
    if (backendErrors) {
        for (let index = 0; index < backendErrors.length; index++) {
            const backendError = backendErrors[index];
            if (
                backendError.key === "agb_code" &&
                form["form"]["allow_agb_code"].checked == true
            ) {
                continue;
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

/**
 * Import and register vaccination.
 * Does the actual POST request to the backend with the valid vaccination data.
 * @param event event
 * @param rows rows
 */
function importRegisterVaccination(event, rows) {
    event.preventDefault();
    if (!rows || !rows.length) {
        return;
    }

    const pubkey = event.target.pubkey.value;
    const parsedPubkey = parsePubkey(pubkey);
    const route = event.target.action;
    const form = event.target;
    setLoadingState(form);

    Promise.all(
        rows.map((row) => {
            // Add base64 pubkey to each row
            row.pubkey = pubkey;

            // Encrypt each row's data
            return Promise.all(
                encryptedFields.map(async (field) => {
                    row[field] = await encryptValue(row[field], parsedPubkey);
                })
            ).then(() => row);
        })
    )
        .then(async (vaccinations) => {
            const token = getXSRFToken();
            await fetch(route, {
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
                    vaccinations: vaccinations,
                }),
            });
            setSuccessState(form);
        })
        .catch((error) => {
            console.error(error);
            setFailedState(form);
        });
}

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
