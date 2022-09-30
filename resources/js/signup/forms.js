import { parsePubkey, encryptValue } from "../encryption";
import { initOrganisationForm } from "./organisation-form";
import { initPhysicianForm } from "./physician-form";
import { getFormData } from "../util";

// Form fields to be encrypted
const encryptedFields = ["bsn", "expected_vaccinations"];

// Fields to remember and pre-fill
const remember = [
    "name",
    "email",
    "company",
    "category",
    "commerce_number",
    "zipcode",
    "house_number",
    "phone",
    "signatory_name",
    "signatory_email",
    "signatory_phone",
    "has_otp",
    "practice_name",
    "practice_phone",
    "delivery_name",
    "delivery_zipcode",
    "delivery_house_number",
];

/**
 * Set old / previous input data on the inputs in the current active form
 */
function setOldInputs(form) {
    for (const field of remember) {
        let data = localStorage.getItem(field);
        if (!data) continue;
        let input = document.getElementById(field);
        input = input ? input : form[field];
        if (!input) continue;
        input.value = data;
        if (field === "has_otp") input[data].click();
        if (input.type == "checkbox") {
            input.checked = data == "on" ? true : false;
        }
    }
}

/**
 * Actually submits the form data.
 * @param originalForm
 * @param formData
 **/
function submitFormData(originalForm, formData) {
    // Create a new duplicate form (with encrypted info)
    const form = document.createElement("form");
    form.method = originalForm.method;
    form.action = originalForm.action;
    form.className = "hidden";
    document.body.appendChild(form);

    Object.keys(formData).forEach((key) => {
        const field = document.createElement("input");
        field.name = key;
        field.value = formData[key].trim();
        form.appendChild(field);
    });

    // Submit the encrypted values
    form.submit();
}

/**
 * Validate the account request form, encrypt the values and submit it.
 * @param event
 **/
function submitAccountRequest(event) {
    event.preventDefault();

    // Get the form's data
    const form = event.target;
    let formData = getFormData(form);

    const pubkey = parsePubkey(formData.pubkey);
    const promises = encryptedFields.map(async (field) => {
        if (formData[field]) {
            formData[field] = await encryptValue(formData[field], pubkey);
        }
    });

    // Iterate through fields to remember
    for (const field of remember) {
        let input = document.getElementById(field);
        input = input ? input : form[field];
        if (input) {
            // Update local storage
            let value = input.value;
            if (input.type == "checkbox" || input.type == "radio") {
                value = input.checked ? "on" : null;
            }
            localStorage.setItem(field, value);
        }
    }

    Promise.all(promises)
        .then(() => {
            submitFormData(form, formData);
        })
        .catch((error) => {
            console.error(error);
        });
}

/**
 * Initialize all forms
 */
export const initForms = async () => {
    // Check if there are forms on this page
    if (!document.querySelector("form")) return;

    const backButton = document.querySelector(".back");
    if (backButton) {
        backButton.addEventListener("click", function (event) {
            event.preventDefault();
            window.history.back();
        });
    }

    // Organisation request form
    const forms = Array.from(document.forms);
    for (let index = 0; index < forms.length; index++) {
        const form = forms[index];

        // Check if the correct forms are on the page
        const submitForms = ["physician-request", "organisation-request"];
        if (submitForms.indexOf(form.id) === -1) continue;

        // Add submit event listener
        form.addEventListener("submit", submitAccountRequest);

        // Add extra contact / physician button (organisation form)
        initOrganisationForm(form);

        // Add listeners for radio buttons in otp code (physician form)
        initPhysicianForm(form);

        // Set errors for dynamic rows / fields
        if (form["errors"]) {
            // Get the errors from the field
            const errors = JSON.parse(form["errors"].value);

            // Extract the errors
            Object.keys(errors).forEach((key) => {
                // Get the first element
                const value = errors[key][0];

                // To find the error span create the correct id
                key = key.replaceAll(".", "-");

                // Find the error span
                // TODO this seems deprecated as there are no error spans anymore, errors are filled by error component
                const errorElement = form.querySelector(`#${key}-error`);
                if (errorElement) {
                    // Make it visible and set the text
                    errorElement.classList.remove("hidden");
                    errorElement.innerHTML = value;
                }
            });
        }

        // Set inputs from local storage
        setOldInputs(form);
    }
};
