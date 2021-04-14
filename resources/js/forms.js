import { importRegisterVaccination, onCsvUpload, validatedRows } from "./csv";
import { logout } from "./logout";
import { getFormData } from "./util";
import { validateBackend, validateRecord } from "./validate";
import { sanitizeRecord } from "./sanitize";
import { normalizeRecord } from "./normalize";
import { fetchEncryptedNotifications } from "./notifications";
import { parsePubkey, encryptValue, encryptedFields } from "./encryption";
import { submitDossier, requestNameData } from "./dossier";
import trans from "./translate";

// Fields to remember and pre-fill
const remember = [
    "vaccine_name",
    "vaccination_number",
    "lot_number",
    "date_of_vaccination",
    "agb_code",
    "applicator",
    "applicator_function",
    "selection_criterion",
    "allow_agb_code",
];

const switchableFields = ["bsn", "zorgnummer"];

/**
 * Show temporary password in the edit user view
 */
function showtemporaryPassword() {
    let passwordField = document.getElementById("temp_pwd");
    passwordField.classList.remove("hidden");
}

/**
 * Set old / previous input data on the inputs in the current active form
 */
function setOldInputs() {
    for (const field of remember) {
        let data = sessionStorage.getItem(field);
        if (!data) continue;
        let input = document.getElementById(field);
        if (!input) continue;
        input.value = data;
        if (input.type == "checkbox") {
            input.checked = data == "on" ? true : false;
        }
    }
}

/**
 * Clear all form validation error messages in the form
 */
function clearFormValidation(form) {
    form.classList.remove("failed");
    form.querySelectorAll(".ro-form-field > span").forEach((span) => {
        span.classList.add("hidden");
        span.classList.remove("fadeout-shrink", "fadein");
    });

    form.querySelectorAll(".ro-error-input").forEach((element) => {
        element.classList.remove("ro-error-input");
    });

    const submitErrorBox = document.getElementById("submitError");
    if (submitErrorBox) {
        submitErrorBox.classList.add("fadeout", "hidden");
    }
}

/**
 * Add validation messages in the form
 */
function setValidationMessage(field, message) {
    if (!field) return;
    field.setCustomValidity(message);
    field.reportValidity();
    let span = field.nextElementSibling;
    if (!span) span = field.parentNode.nextElementSibling;
    if (span) {
        const spanText = span.querySelector(".text");
        if (!spanText) return;
        spanText.innerHTML = message;
        span.classList.remove("hidden");
        span.classList.add("fadein", "fadeout-shrink");
    }
}

function resetValidity(form) {
    Array.from(form.elements).forEach((input) => {
        input.setCustomValidity("");
        input.reportValidity();
    });
}

/**
 * Submit the register vaccination form
 */
async function submitRegisterVaccination(event) {
    event.preventDefault();
    const form = event.target;

    // Clear current validation messages
    clearFormValidation(form);

    // Get the form's data and normalize and validate them
    let formData = normalizeRecord(getFormData(form));

    // Swap out the location dropdown data in case of bescas
    if (formData["type"] === "bescas") {
        formData["location"] = formData["location_bescas"];
    }

    // Swap out the date of birth in case of sedula
    if (formData["type"] === "sedula") {
        formData["date_of_birth"] = formData["date_of_birth_sedula"];
    }

    // Ignore dropdown data for bescas
    delete formData["location_bescas"];
    delete formData["date_of_birth_sedula"];

    // Validate the formData
    let errors = validateRecord(
        formData,
        form.vaccineProductNames.value,
        form.vaccinationBatches.value
    );

    errors = errors ? errors : [];
    let backendErrors = [];

    // Only check extra values in the backend if the entire form is correct
    // to reduce backend calls
    if (!errors.length) {
        backendErrors = await validateBackend([formData], {
            agbCode: formData["validate_agb_code_route"],
        });
        if (backendErrors.length) {
            const filteredBackendErrors = [];
            for (let index = 0; index < backendErrors.length; index++) {
                const backendError = backendErrors[index];
                // Special case for AGB Code validation
                // Ask user if they want to proceed or not
                if (
                    backendError.key === "agb_code" &&
                    formData["allow_agb_code"]
                ) {
                    continue;
                }
                filteredBackendErrors.push(backendError);
            }
            errors = errors.concat(filteredBackendErrors);
        }
    }

    if (errors.length) {
        form.classList.add("invalid");
        errors.forEach(({ key, error }) => {
            if (key === "location" && formData["type"] === "bescas") {
                key = "location_bescas";
            }
            if (key === "date_of_birth" && formData["type"] === "sedula") {
                key = "date_of_birth_sedula";
            }
            setValidationMessage(form[key], error);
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
        if (input) {
            // Update local storage
            let value = input.value;
            if (input.type == "checkbox") {
                value = input.checked ? "on" : null;
            }
            sessionStorage.setItem(field, value);
        }
    }

    // Sanitize and Encrypt the form data
    const zkviMode = formData["type"] == "dossier";
    formData = sanitizeRecord(formData);
    const pubkey = parsePubkey(formData.pubkey);
    const promises = encryptedFields.map(async (field) => {
        if (formData[field] === undefined) formData[field] = "";
        formData[field] = await encryptValue(formData[field], pubkey);
    });

    Promise.all(promises)
        .then(() => {
            formData["js_detected"] = "1";

            // Create duplicate form to set all encrypted values
            let newForm = document.createElement("form");
            newForm.id = "newForm";
            newForm.method = form.method;
            newForm.action = form.action;
            newForm.className = "hidden";
            document.body.appendChild(newForm);

            // Get encrypted data
            Object.keys(formData).forEach((key) => {
                if (
                    key != "vaccineProductNames" &&
                    key != "vaccinationBatches"
                ) {
                    const field = document.createElement("input");
                    field.name = key;
                    field.value = formData[key];

                    // Add new field to the duplicated form
                    newForm.appendChild(field);
                }
            });

            // Do the actual submit
            if (zkviMode) {
                submitDossier(newForm, formData, form);
            } else {
                newForm.submit();
            }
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

    // Fetch the encrypted notification forms
    // and display it on the /notifications page
    if (document.querySelector("#notificationContainer")) {
        fetchEncryptedNotifications();
    }

    // Add submit handler for register vaccination form
    let registerVaccinationForm = document.forms["register-vaccination"];
    if (registerVaccinationForm) {
        // Add event handlers for the type switch
        const typeElement = registerVaccinationForm.querySelector(
            "#type-switcher"
        );

        typeElement.addEventListener("input", function (event) {
            const selectedType = event.target.value;
            registerVaccinationForm.classList = [];
            registerVaccinationForm.classList.add(selectedType);

            // Reset values from other 'hidden/switchable' fields after
            // changing the type, prevent validation from getting stuck
            switchableFields.forEach((field) => {
                if (registerVaccinationForm[field] && selectedType !== field) {
                    registerVaccinationForm[field].value = "";
                }
            });

            // Clear existing customValidation after switching types
            resetValidity(registerVaccinationForm);
        });

        // Submit handler
        registerVaccinationForm.addEventListener(
            "submit",
            submitRegisterVaccination
        );

        registerVaccinationForm
            .querySelector("button")
            .addEventListener("click", function () {
                resetValidity(registerVaccinationForm);
            });
    }

    // Add submit handler for csv file import
    let importVaccinationForm = document.querySelector("#import-vaccination");
    if (importVaccinationForm) {
        const csvFileInput = importVaccinationForm.querySelector("#csvfile");

        // Add change handler to when file gets added to the form input
        csvFileInput.addEventListener(
            "change",
            async function (event) {
                // Get all the form data
                // PubKey, vaccinationBatches and vaccineProductNames
                let formData = normalizeRecord(
                    getFormData(importVaccinationForm)
                );
                onCsvUpload(event, formData);
            }.bind(importVaccinationForm)
        );

        importVaccinationForm["allow_agb_code"].addEventListener(
            "click",
            async function () {
                if (!csvFileInput.files.length) return;
                let formData = normalizeRecord(
                    getFormData(importVaccinationForm)
                );
                onCsvUpload({ target: csvFileInput }, formData);
            }.bind(importVaccinationForm)
        );

        importVaccinationForm.addEventListener(
            "submit",
            function handleSubmit(event) {
                importRegisterVaccination(event, validatedRows);
                importVaccinationForm.querySelector(
                    ".import-button"
                ).disabled = true;
            }
        );
    }

    // Add dossier form
    let dossierForm = document.querySelector("#import-dossier");
    if (dossierForm) {
        dossierForm.addEventListener("submit", submitRegisterVaccination);

        // Add event listener for looking up names
        const requestDataButton = document.querySelector("#requestData");
        requestDataButton.addEventListener("click", function () {
            let formData = normalizeRecord(getFormData(dossierForm));
            const zkviPubkey = parsePubkey(formData.zkviPubKey);
            const bsn = formData["bsn"];
            const date_of_birth = formData["date_of_birth"];
            if (!bsn || !date_of_birth) {
                // TODO: handle this
                console.log(
                    "not enough information supplied to lookup endpoint"
                );
            } else {
                requestNameData(dossierForm, bsn, date_of_birth, zkviPubkey);
            }
        });

        const printButton = document.querySelector("#executePrint");
        printButton.addEventListener("click", function () {
            window.print();
        });

        dossierForm
            .querySelector("button[type='submit']")
            .addEventListener("click", function () {
                resetValidity(dossierForm);
            });
    }

    let dossierImportVaccinationForm = document.querySelector(
        "#import-dossier-vaccination"
    );
    if (dossierImportVaccinationForm) {
        dossierImportVaccinationForm.addEventListener(
            "submit",
            submitRegisterVaccination
        );

        // Add event listener for looking up names
        const qrCodeField = document.querySelector("#qr_code");
        qrCodeField.addEventListener("change", function (event) {
            const qrCodeData = event.target.value;
            let parsedQrData = null;
            try {
                parsedQrData = JSON.parse(qrCodeData);
            } catch (error) {
                // TODO handle this
                console.error(error);
                namePreview.innerHTML = trans("Failed to read Qr code");
                return;
            }
            const namePreview = document.getElementById("confirm_name");
            // const dossierIdField = document.getElementById("dossier_id");
            if (!parsedQrData) {
                // TODO handle this
                return;
            }

            if (!parsedQrData.dossier_id || !parsedQrData.label) {
                // TODO handle this
                namePreview.innerHTML = trans("Failed to read Qr code");
                return;
            }

            namePreview.innerHTML = parsedQrData.label;
            [
                "dossier_id",
                "date_of_vaccination",
                "vaccine_name",
                "location",
                "lot_number",
                "vaccination_number",
                "selection_criterion",
            ].forEach((fieldId) => {
                if (parsedQrData[fieldId]) {
                    const field = document.getElementById(fieldId);
                    if (field) {
                        field.value = parsedQrData[fieldId];
                    }
                }
            });
        });

        dossierImportVaccinationForm
            .querySelector("button[type='submit']")
            .addEventListener("click", function () {
                resetValidity(dossierImportVaccinationForm);
            });
    }

    const logoutLink = document.querySelector("#logout");
    if (logoutLink) {
        logoutLink.addEventListener("click", logout);
    }

    const showTempPassword = document.querySelector("#tempPasswordButton");
    if (showTempPassword) {
        showTempPassword.addEventListener("click", showtemporaryPassword);
    }

    // Set old input data in fields
    setOldInputs();
};
