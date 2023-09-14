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
            field.getAttribute("data-error-element-id"),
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
export const setFieldRequired = (field, required) => {
    if (!field) {
        return;
    }

    if (field instanceof RadioNodeList) {
        field.forEach((field) => setFieldRequired(field, required));
        return;
    }

    if (!(field instanceof HTMLElement)) {
        return;
    }

    if (required) {
        field.setAttribute("required", "");
    } else {
        field.removeAttribute("required");
    }

    showFieldMessage(field, required);
    setRowRequired(field, required);
    field.setCustomValidity("");
};

export const removeRequiredFromInputIfHidden = (field) => {
    if (!field) {
        return;
    }

    if (field.offsetParent) {
        return;
    }

    field.removeAttribute("required");
};

const getFieldParentNode = (field) => {
    if (!field) {
        return;
    }

    let parent = field.parentNode;
    if (!parent) {
        return;
    }

    if (parent.classList.contains("line-element") && parent.parentNode) {
        parent = parent.parentNode;
    }
    return parent;
};

const showFieldMessage = (field, show) => {
    if (!field) {
        return;
    }

    const parent = getFieldParentNode(field);
    if (!parent) {
        return;
    }

    const message = parent.querySelector(".nota-bene");
    if (!message) {
        return;
    }

    if (show) {
        message.classList.remove("hidden");
    } else {
        message.classList.add("hidden");
    }
};

/**
 * Toggle the required class on row of a form field.
 * @param {HTMLElement} field
 * @param {boolean | undefined} required
 */
const setRowRequired = (field, required) => {
    if (!field) {
        return;
    }

    let row = getFieldParentNode(field);
    if (!row) {
        return;
    }

    if (row && row.parentNode) {
        row = row.parentNode;
    }

    if (required) {
        row.classList.add("required");
    } else {
        row.classList.remove("required");
    }
};

/**
 * Update required states based on selected registration `type`.
 * @param {HTMLFormElement} form
 */
export const updateFormFieldRequiredStates = (form) => {
    const type = form.elements.type.value;
    forEachFormElement(form, (field) => {
        setFieldRequired(field, isRequiredField(field.name, type));
    });
};

export const forEachFormElement = (form, callback) => {
    if (!form || !form.elements) {
        return;
    }

    for (const field of form.elements) {
        if (!field.name) {
            continue;
        }

        callback(field);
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

// TODO: implement better fix for row index overlap bug
let rowId = 0;

/**
 * Adds template with buttons to the view
 * Used in the physician form (Adding extra organisations) and in
 * the organisationform (Adding extra contacts)
 *
 * @param event
 * @param element
 * @param data  Must be array with objects that contain row information:
 * [{
 *  data: data array name e.g. contacts,
 *  class: name of the class of this row e.g. contact_name
 *  property: the property this value will be saved against .e.g. name
 *  value: the value this input will have
 * }]
 * @param removeClass the class of the remove button
 * @param parentClass the class of the created row
 *
 **/
export const addDynamicRow = (
    event,
    element,
    data,
    removeClass,
    parentClass,
) => {
    // Get the template
    const template = event.target.parentElement.querySelector("template");

    if (!template) return console.error("Template not found");

    // Clone the template
    let cloned = template.content.cloneNode(true);

    // Set the correct name and id of the inputs
    data = data.forEach((item) => {
        // Create the name for the input: contact[0][name]
        const dataItem = item["data"];
        const propertyItem = item["property"];
        const label = cloned.querySelector(`label${item["class"]}`);
        const input = cloned.querySelector(`:not(label)${item["class"]}`);
        const inputId = `${dataItem}-${rowId}-${propertyItem}`;
        const inputName = `${dataItem}[${rowId}][${propertyItem}]`;
        label.for = inputId;
        input.id = inputId;
        input.name = inputName;
        input.required = true;
        if (item["value"]) input.value = item["value"];

        // Matching the error return from laravel
        const error = cloned.querySelector(".error");
        if (error) {
            error.id = `${dataItem}-${rowId}-${propertyItem}-error`;
            input.setAttribute("aria-describedby", error.id);
        }
    });

    // TODO: implement better fix for row index overlap bug
    rowId += 1;

    // Add event listener for remove button
    const removeButton = cloned.querySelector(`button${removeClass}`);
    if (removeButton) {
        if (!removeButton) return;
        removeButton.addEventListener("click", (event) => {
            // Remove current row
            event.target.closest(parentClass).remove();

            // Prevent deleting of the only row
            setDisabledIfOnlyRow(element, removeClass);
        });
    }

    // Add the template to the wrapper
    element.appendChild(cloned);

    // Ensure the delete buttons are enabled if there's more than 1 row
    setDisabledIfOnlyRow(element, `button${removeClass}`);
};

/**
 * @param {HTMLElement} element
 * @param {string} selector
 */
function setDisabledIfOnlyRow(element, selector) {
    const elements = element.querySelectorAll(selector);
    elements.forEach((element) => {
        element.disabled = elements.length == 1;
    });
}
