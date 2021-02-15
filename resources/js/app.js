import "alpinejs";

import {
    parsePubkey,
    encryptValue,
    generateKeyPair,
    toHex,
    decryptValue,
} from "./encryption";
import { fetchNotifications } from "./notifications";
import { normalizeRecord } from "./normalize";
import { validateRecord } from "./validate";
import { sanitizeRecord } from "./sanitize";
import { parseCsvFile } from "./csv";
import { getFormData, getXSRFToken } from "./util";

// Form fields to be encrypted
const encrypt = [
    "type",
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
    "lot_number",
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
    "surname",
    "date_of_birth",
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
        // Display extra error information about the submission
        const submitErrorBox = document.getElementById("submitError");
        if (submitErrorBox) {
            submitErrorBox.classList.remove("hidden");
        }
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
    // Get the uploaded file from the form
    const file = form.elements.csvfile.files[0];
    let formData = normalizeRecord(getFormData(form));

    parseCsvFile(file, formData).then(
        (rows) => {
            cb({ status: "ready", rows });
        },
        (error) => {
            if (error.name === "ValidationError") {
                cb({ status: "validation_errors", errors: error.errors });
            } else {
                cb({ status: "parse_error" });
            }
        }
    );
};

window.importCsv = (form, rows, cb) => {
    if (!rows || !rows.length) {
        cb({ status: "failed", error: "An unexpected error occurred" });
        return;
    }

    const pubkey = form.pubkey.value;
    const parsedPubkey = parsePubkey(pubkey);
    const route = form.action;

    Promise.all(
        rows.map((row) => {
            // Add base64 pubkey to each row
            row.pubkey = pubkey;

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

window.logout = async () => {
    const logoutRoute = document.getElementById("logoutRoute").value;
    const response = await fetch(logoutRoute, {
        method: "POST",
        credentials: "same-origin",
        headers: {
            "X-XSRF-TOKEN": getXSRFToken(),
        },
        redirect: "follow",
    });
    if (response.ok) {
        window.location = "/";
    }
};

window.showTemporaryPassword = () => {
    let passwordField = document.getElementById("temp_pwd");
    passwordField.classList.remove("hidden");
};

function clearFormValidation(form) {
    form.querySelectorAll(".ro-form-field > span").forEach((span) => {
        span.classList.add("hidden");
    });

    form.querySelectorAll(".ro-error-input").forEach((element) => {
        element.classList.remove("ro-error-input");
    });

    const submitErrorBox = document.getElementById("submitError");
    if (submitErrorBox) {
        submitErrorBox.classList.add("hidden");
    }
}

function setValidationMessage(field, message) {
    let fieldElement = document.getElementById(field);
    if (!fieldElement) return;
    // Make border of the input field red
    fieldElement.classList.add("ro-error-input");
    const span = fieldElement.nextElementSibling;
    if (span) {
        span.classList.remove("hidden");
        span.querySelector(".text").innerHTML = message;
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
                    const fieldElement = document.getElementById(field);
                    if (fieldElement) {
                        if (fieldElement.value !== "") {
                            return window.resetNotificationPolling();
                        }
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

function generateCsvNotifications(notifications) {
    // Get the templates for CSV notifications
    const container = document.getElementById("notificationContainer");
    if (!container) return;
    const template = document.getElementById("notificationCsv");
    let newNotification = template.content.cloneNode(true);
    const templateRow = document.getElementById("notificationCsvRow");

    // Get the source information from the first notification
    let firstNotification = notifications[0];
    let source_filename = newNotification.querySelector(".source_filename");
    let registered_at = newNotification.querySelector(".registered_at");
    let source_submitted_at = newNotification.querySelector(
        ".source_submitted_at"
    );
    // Set the source information on the template
    source_filename.innerHTML = firstNotification.source_filename;
    source_submitted_at.innerHTML = firstNotification.source_submitted_at;
    registered_at.innerHTML = firstNotification.registered_at;

    notifications.forEach((notification) => {
        // Make a new row for every notification
        let newRow = templateRow.content.cloneNode(true);
        let field_row = newRow.querySelector(".field_row");
        field_row.innerHTML = notification.source_row;

        let field_reasons = newRow.querySelector(".field_reasons");
        let field_resolved = newRow.querySelector(".field_resolved");
        field_resolved.setAttribute("name", notification.id);
        Object.keys(notification.message).forEach(function (key) {
            field_reasons.innerHTML += `<p> ${key}: ${notification.message[key]} </p>`;
        });

        // Append new row to table
        newNotification.querySelector("tbody").appendChild(newRow);
    });
    container.appendChild(newNotification);
}

function generateNotifications(notifications) {
    // Get the templates for normal notifications
    const container = document.getElementById("notificationContainer");
    if (!container) return;
    const template = document.getElementById("notification");
    let newNotification = template.content.cloneNode(true);

    notifications.forEach((notification) => {
        let registered_at = newNotification.querySelector(".registered_at");
        registered_at.innerHTML = notification.registered_at;

        let field_reason = newNotification.querySelector(".notificationBody");
        let field_resolved = newNotification.querySelector(".field_resolved");
        field_resolved.setAttribute("name", notification.id);
        Object.keys(notification.message).forEach(function (key) {
            field_reason.innerHTML += `<p><span class='font-semibold'> ${key}</span>: ${notification.message[key]} </p>`;
        });
    });
    container.appendChild(newNotification);
}

function addNotifications(notifications) {
    if (notifications[0].source_filename) {
        generateCsvNotifications(notifications);
        return;
    }
    generateNotifications(notifications);
}

async function fetchEncryptedNotifications() {
    const pair = await generateKeyPair();
    const notifications = await fetchNotifications(
        "/notifications/fetch",
        toHex(pair.publicKey)
    );
    const decryptedNotifications = {};
    for (const notification of notifications.notifications) {
        const message = await decryptValue(
            notification.message,
            pair.publicKey,
            pair.privateKey
        );
        notification.message = JSON.parse(String.fromCharCode(...message));
        // For csv notifications use the file name and the submitted_at date to group the notifications
        // For non csv notifications just use the id
        let groupedLabel = notification.source_filename
            ? notification.source_filename + notification.source_submitted_at
            : notification.id;

        if (!(groupedLabel in decryptedNotifications)) {
            decryptedNotifications[groupedLabel] = [];
        }
        decryptedNotifications[groupedLabel].push(notification);
    }
    Object.keys(decryptedNotifications).forEach(function (groupedLabel) {
        addNotifications(decryptedNotifications[groupedLabel]);
    });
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
    fetchEncryptedNotifications();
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
