import { isRequiredField } from "./validate";

/**
 * Set or clear validation message on a form field.
 * @param {HTMLElement} field
 * @param {string|undefined} message
 */
export const setFieldValidation = (field, message) => {
    if (!field || field.type === "hidden" || field.type === "submit") return;
    if (typeof field.setCustomValidity === "function") {
        field.setCustomValidity(message || "");
    }
    const errorElement = getErrorElement(field);
    if (!errorElement) return;
    errorElement.innerText = message;
    if (message) {
        errorElement.classList.remove("hidden");
    } else {
        errorElement.classList.add("hidden");
    }
};

/**
 * Get the error element of field or default error message field
 * @param {HTMLElement} field
 * @return {HTMLElement | undefined}
 */
export const getErrorElement = (field) => {
    if (field instanceof NodeList) field = field[0];
    if (!field) return;
    if (field.hasAttribute("data-error-element-id")) {
        // Explicitly state the id when aria-describedby contains more than 1 element
        return document.getElementById(
            field.getAttribute("data-error-element-id")
        );
    }
    if (field.hasAttribute("aria-describedby")) {
        return document.getElementById(field.getAttribute("aria-describedby"));
    }

    return field.parentNode.querySelector(".error:not(#submitError)");
};

/**
 * Clear all form validation error messages in the form.
 * @param {HTMLFormElement} form
 */
export const clearFormValidation = (form) => {
    for (const element of form.elements) {
        setFieldValidation(element, "");
    }

    const submitErrorBox = document.getElementById("submitError");
    if (submitErrorBox) {
        submitErrorBox.classList.add("hidden");
    }
};

/**
 * Dismiss all previous form success and error messages upon changing values
 * @param {HTMLFormElement} form
 */
export const dismissFormNotifications = (form) => {
    const sections = document.getElementsByTagName("section");

    form.addEventListener("input", function () {
        for (const section of sections) {
            if (section.matches(".confirmation.no-print, .error.no-print")) {
                section.classList.add("hidden");
            }
        }
    });
};

/**
 * Toggle the required attribute and indicator of a form field.
 * @param {HTMLElement} field
 * @param {boolean | undefined} required
 */
const setFieldRequired = (field, required) => {
    const message = field.parentNode.querySelector(".nota-bene");
    if (required) {
        field.setAttribute("required", "");
        message && message.classList.remove("hidden");
    } else {
        field.removeAttribute("required");
        message && message.classList.add("hidden");
    }
    field.setCustomValidity("");
};

/**
 * Update required states based on selected registration `type`.
 * @param {HTMLFormElement} form
 */
export const updateFormFieldRequiredStates = (form) => {
    const type = form.elements.type.value;
    for (const field of form.elements) {
        setFieldRequired(field, isRequiredField(field.name, type));
    }
};

/**
 * Set innerText on e.g. a <p class=error>, and toggle its hidden state. Use
 * message=="" to hide the element.
 * @param {HTMLElement} element
 * @param {string} message
 */
export function setFormMessage(element, message) {
    element.innerText = message;
    if (message) {
        element.classList.remove("hidden");
    } else {
        element.classList.add("hidden");
    }
}
