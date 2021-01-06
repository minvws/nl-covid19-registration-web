import "alpinejs";

import Papa from "papaparse/papaparse.min";

import { parsePubkey, encryptValue } from "./encryption";
import { fetchNotifications } from "./notifications";
import { normalizeRecord } from "./normalize";
import { validateRecord } from "./validate";
import { sanitizeRecord } from "./sanitize";
import { getFormData, getXSRFToken } from "./util";

// Form fields to be encrypted
const encrypt = [
    // "type", // TODO figure out why this prevents successful registration
    "source",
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
    "filename",
    "row_number",
];

// Fields to remember and pre-fill
const remember = [
    "location",
    "vaccine_name",
    "vaccination_number",
    "date_of_vaccination",
    "agb_code",
    "applicator",
    "applicator_function",
    "selection_criterion",
];

// Fields that should be empty before showing notification
const shouldBeEmptyForNotification = [
    "bsn",
    "zorgnummer",
    "date_of_birth",
    "lot_number",
    "note",
];

let clearValidationTimeout,
    idleTimer,
    pollInterval,
    logoutTimer,
    countdownTimer;

/**
 * Validate the registration form, encrypt the values and submit it.
 **/
window.submitRegisterVaccination = (event) => {
    // Prevent the standard submission of the form
    event.preventDefault();

    // Stop auto-disappearing messages
    clearTimeout(clearValidationTimeout);

    // Get the form
    const form = document.getElementById("register-vaccination");

    // Clear current validation messages
    clearFormValidation(form);

    // Get the form's data and normalize and validate them
    let formData = normalizeRecord(getFormData(form));
    const errors = validateRecord(formData);

    if (errors) {
        errors.forEach(({ key, error }) => {
            setValidationMessage(key, error);
        });
        return;
    }

    // Iterate through fields to remember
    for (const field of remember) {
        let input = document.getElementById(field);
        // Update local storage
        localStorage.setItem(field, input.value);
    }

    // Sanitize and Encrypt the form data
    formData = sanitizeRecord(formData);
    const pubkey = parsePubkey(formData.pubkey);
    const promises = encrypt.map(async (field) => {
        formData[field] = await encryptValue(formData[field], pubkey);
    });

    Promise.all(promises)
        .then(() => {
            formData["js_detected"] = "1";
            submitFormData(form, formData);
        })
        .catch((error) => {
            console.error(error);
            // TODO show user form-level warning
        });
};

/**
 * Parses vaccination registrations form a CSV file and calls back with a state
 * object for the import form's alpine logic.
 */
window.parseCsv = (form, cb) => {
    // Get the form, its pubkey, and the uploaded file
    const pubkey = form.elements.pubkey.value;
    const file = form.elements.csvfile.files[0];
    let filename = form.elements.csvfile.value;
    if (filename) {
        // Remove the [/full/path/to/]filename
        filename = filename.split(/\/|\\/).slice(-1)[0];
    }

    Papa.parse(file, {
        header: true,
        error: (error) => {
            cb({ status: "parse_error", error });
        },
        complete: (results) => {
            const { rows, errors } = processCsvData(
                results.data,
                pubkey,
                filename
            );

            if (errors.length) {
                cb({ status: "validation_errors", errors });
            } else {
                cb({ status: "ready", rows });
            }
        },
    });
};

/**
 * Normalize, validate and sanitize the CSV rows.
 */
function processCsvData(data, pubkey, filename) {
    const errors = [];
    const rows = data.map((row, i) => {
        // Normalize the input data
        row = normalizeRecord(row);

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
        row.pubkey = pubkey;
        row.row_number = String(i + 2);
        row.filename = filename || "";

        return row;
    });

    return { errors, rows };
}

window.importCsv = (form, rows, cb) => {
    if (!rows || !rows.length) {
        cb({ status: "failed", error: "An unexpected error occurred" });
        return;
    }

    const parsedPubkey = parsePubkey(form.pubkey.value);
    const route = form.action;

    Promise.all(
        rows.map((row) => {
            // Encrypt each row's data
            return Promise.all(
                encrypt.map(async (field) => {
                    row[field] = await encryptValue(row[field], parsedPubkey);
                })
            ).then(() => row);
        })
    )
        .then(async (vaccinations) => {
            const response = await fetch(
                route,
                getRequestOptions(getXSRFToken(), { vaccinations })
            );

            if (response.ok) {
                cb({ status: "done" });
            } else {
                cb({ status: "failed", error: response.statusText });
            }
        })
        .catch((error) => {
            console.error(error);
            cb({ status: "failed", error: error && error.message });
        });
};

/**
 * Enable/disable the "mark as resolved" button as the confirmation checkbox is
 * checked/unchecked.
 */
window.toggleNotificationReadConfirmed = (event) => {
    const form = event.currentTarget.closest("form");
    const button = form.querySelector("button");
    if (event.currentTarget.checked) {
        button.removeAttribute("disabled");
    } else {
        button.setAttribute("disabled", "");
    }
};

const getRequestOptions = (XSRFToken, data) => ({
    credentials: "same-origin",
    headers: XSRFToken
        ? {
              "Content-Type": "application/json",
              "X-Requested-With": "XMLHttpRequest",
              "X-XSRF-TOKEN": XSRFToken,
          }
        : {
              "Content-Type": "application/json",
              "X-Requested-With": "XMLHttpRequest",
          },
    method: "POST",
    body: JSON.stringify(data),
});

/**
 * Reset polling timer.
 */
window.resetNotificationPolling = () => {
    clearInterval(idleTimer);
    clearInterval(pollInterval);
    initIdleTimer();
};

/**
 * Reset logout timer.
 */
window.resetLogoutTimeout = () => {
    clearTimeout(logoutTimer);
    clearInterval(countdownTimer);
    initLogoutTimeout();
    document.getElementById("idleWarning").classList.add("hidden");
};

window.logout = () => {
    document.getElementById("logoutForm").submit();
};

function clearFormValidation(form) {
    form.querySelectorAll(".ro-form-field > span").forEach((span) => {
        span.classList.add("hidden");
    });
}

function setValidationMessage(field, message) {
    const span = document.getElementById(field).nextElementSibling;
    if (span) {
        span.classList.remove("hidden");
        span.innerHTML = message;
    }
}

function submitFormData(originalForm, formData) {
    const form = document.createElement("form");
    form.method = originalForm.method;
    form.action = originalForm.action;
    form.className = "hidden";
    document.body.appendChild(form);

    Object.keys(formData).forEach((key) => {
        const field = document.createElement("input");
        field.name = key;
        field.value = formData[key];
        form.appendChild(field);
    });

    form.submit();
}

/**
 * Show logout warning dialog.
 */
function logoutCountdown() {
    const timeout = document.getElementById("logoutCountdown").value;
    let timeleft = timeout;
    document.getElementById("idleWarning").classList.remove("hidden");
    countdownTimer = setInterval(() => {
        if (timeleft <= 0) {
            clearInterval(countdownTimer);
            window.logout();
        }
        document.getElementById("progressBar").value = timeout - timeleft;
        timeleft -= 1;
    }, 1000);
}

/**
 * Start idle timer for logout.
 */
function initLogoutTimeout() {
    let timeout = parseInt(document.getElementById("logoutTimeout").value, 10);
    logoutTimer = setTimeout(logoutCountdown, timeout * 1000);
}

/**
 * Poll for notifications.
 */
function pollNotifications() {
    const timeout = document.getElementById("idlePolling").value;
    pollInterval = setInterval(async () => {
        try {
            // Notifications API returns boolean
            const hasNotifications = await fetchNotifications(
                document.getElementById("notificationsRoute").value
            );
            if (hasNotifications === true) {
                for (const field of shouldBeEmptyForNotification) {
                    // Reset polling when field not empty
                    if (document.getElementById(field).value !== "") {
                        return window.resetNotificationPolling();
                    }
                }
                document
                    .getElementById("notificationWarning")
                    .classList.remove("hidden");
            }
        } catch (error) {
            console.error("Failed to fetch notifications:", error);
            window.resetNotificationPolling();
        }
    }, timeout * 1000);
}

/**
 * Start idle timer for polling notifications.
 */
const initIdleTimer = () => {
    const timeout = parseInt(document.getElementById("idleTimer").value);
    idleTimer = setTimeout(pollNotifications, timeout * 1000);
};

/**
 * Start idle timer and if possible pre-fil fields at page load.
 */
document.addEventListener("DOMContentLoaded", () => {
    initLogoutTimeout();
    initIdleTimer();
    // Iterate through fields
    for (const field of remember) {
        // Get data from localStorage
        let data = localStorage.getItem(field);
        if (data) {
            // Get fields
            let input = document.getElementById(field);
            if (input) {
                // Update field with data
                input.value = data;
            }
        }
    }
});
