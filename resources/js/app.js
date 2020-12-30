import "alpinejs";
import "@kingshott/iodine";

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */
import axios from "axios";
axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

import { validate } from "./validation";
import { parsePubkey, encryptValue } from "./encryption";

// Form validation rules
const rules = {
    bsn: ["required", "numeric", "bsn"], // TODO only required when type=bsn
    // TODO add validators for zorgnummer / year_of_birth
    // TODO add all other validators
    serial: ["required"], // TODO validation?!
    location: ["required", "string", "minimum:1", "maximum:128"],
};

// Form fields to be encrypted
const encrypt = [
    "bsn",
    "zorgnummer",
    "year_of_birth",
    "date_of_vaccination",
    "serial",
    "location",
    "vaccine_name",
    "vaccination_number",
    "abg",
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
    "abg",
    "applicator",
    "applicator_function",
    "selection_criterion",
];

// Fields that should be empty before showing notification
const shouldBeEmptyForNotification = [
    "bsn",
    "zorgnummer",
    "year_of_birth",
    "serial",
    "note",
];

let clearValidationTimeout, idleTimer, pollInterval, logoutTimer;
let valid = false;

/**
 * Validate the registration form, encrypt the values and submit it.
 **/
window.register = async (event) => {
    // Prevent the standard submission of the form
    event.preventDefault();
    // Reset the flag
    valid = true;
    // Stop auto-disappearing messages
    clearTimeout(clearValidationTimeout);
    // Iterate through the form fields to validate
    for (const field in rules) {
        // Locate the field's input and validation span
        let input = document.getElementById(field);
        let message = input.nextElementSibling;
        // Hide all existing messages
        message.classList.add("hidden");
        // Validate the field's value
        let result = validate(input.value, rules[field]);
        // Handle any failed validation
        if (result !== true) {
            // Toggle the flag
            valid = false;
            // Update the form
            message.classList.remove("hidden");
            message.innerHTML = result;
        }
    }
    // Check whether or not to submit the form
    if (!valid) {
        // Automatically hide warnings after 3 seconds
        clearValidationTimeout = setTimeout(() => {
            for (const field in rules) {
                let message = document.getElementById(field).nextElementSibling;
                message.classList.add("hidden");
            }
        }, 3000);
        return;
    }
    // Iterate through fields to remember
    for (const field of remember) {
        let input = document.getElementById(field);
        // Update local storage
        localStorage.setItem(field, input.value);
    }
    let form = document.getElementById("banaan");
    // Get the pubkey from the form
    const pubkey = parsePubkey(document.getElementById("pubkey").value);
    // Iterate through the form fields to encrypt
    for (const field of encrypt) {
        // Locate the field's input
        let input = document.getElementById(field);
        // Hide the field
        input.setAttribute("type", "hidden");
        input.setAttribute("class", "hidden");
        if (input.nodeName.toLowerCase() === "select") {
            let value = input.value;
            input.remove();
            input = document.createElement("input");
            input.name = field;
            input.value = value;
            form.appendChild(input);
        }
        // Replace form field value with encrypt data
        input.value = await encryptValue(input.value, pubkey);
    }

    // Let backend know we have detected javascript
    let input = document.getElementById("js_detected");
    input.value = "1";

    form.setAttribute("class", "hidden");
    form.submit();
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
    clearInterval(logoutTimer);
    initLogoutTimeout();
    document.getElementById("idleWarning").setAttribute("class", "hidden");
};

/**
 * Show logout warning dialog.
 */
function logoutCountdown() {
    const timeout = document.getElementById("logoutCountdown").value;
    let timeleft = timeout;
    document.getElementById("idleWarning").setAttribute("class", "block");
    const countdownTimer = setInterval(() => {
        if (timeleft <= 0) {
            clearInterval(countdownTimer);
            document.getElementById("logoutForm").submit();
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
    pollInterval = setInterval(() => {
        axios.get("/notifications").then(function (response) {
            // Notifications API returns boolean
            if (response.data) {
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
        });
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
 * Switch input type from BSN to Zorgnummer or Weigeraar (year of birth)
 * @param registrationType
 */
window.switchRegistration = (registrationType) => {
    [...document.querySelectorAll(".block_registration")].forEach(
        (fieldBlock) => {
            fieldBlock.classList.add("hidden");
        }
    );
    document
        .querySelector(".block_" + registrationType)
        .classList.remove("hidden");
};
