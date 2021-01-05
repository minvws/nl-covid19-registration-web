import "alpinejs";

import { parsePubkey, encryptValue } from "./encryption";
import { fetchNotifications } from "./notifications";
import { validateForm } from "./validation";
import { getFormData } from "./util";

// Form validation rules
const baseRules = {
    lot_number: ["required"],
    location: ["required", "string", "minimum:1", "maximum:128"],
    surname: ["required", "string", "minimum:1"],
    vaccination_number: ["in:1,2"],
    date_of_birth: ["required", "year_of_birth"], // yes, date of birth is a year
};

// Apply specific rules depending on the selected registration `type`
const rulesByType = {
    bsn: Object.assign({}, baseRules, {
        bsn: ["required", "numeric", "bsn"],
    }),
    zorgnummer: Object.assign({}, baseRules, {
        zorgnummer: ["required"],
    }),
};

// Form fields to be emptied before encryption depending on the selected registration `type`
const sanitizeByType = {
    bsn: ["zorgnummer"],
    zorgnummer: ["bsn"],
};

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

    // Get the form's data and validate them
    const formData = getFormData(form);
    const type = formData.type;
    const rules = rulesByType[type] || baseRules;
    const errors = validateForm(formData, rules);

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
    if (sanitizeByType[formData.type]) {
        sanitizeByType[formData.type].forEach((key) => {
            formData[key] = "";
        });
    }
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

/**
 * Switch input type (bsn/zorgnummer/no-opt-in)
 * @param registrationType
 */
window.switchRegistration = (registrationType) => {
    const switchTo = "block_" + registrationType;
    [...document.querySelectorAll(".block_registration")].forEach(
        (fieldBlock) => {
            if (fieldBlock.classList.contains(switchTo)) {
                fieldBlock.classList.remove("hidden");
            } else {
                fieldBlock.classList.add("hidden");
            }
        }
    );
};
