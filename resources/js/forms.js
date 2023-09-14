import { importRows, onCsvUpload, validatedRows } from "./csv";
import { getFormData } from "./util";
import { validateBackend, validateRecord, validTypes } from "./validate";
import { date, normalizeRecord, vaccinationBatches } from "./normalize";
import { parsePubkey, encryptValue, encryptedFields } from "./encryption";
import {
    submitDossier,
    requestNameData,
    parseQrCodeOrDossierId,
} from "./dossier";
import { sanitizeRecord } from "./sanitize";
import __ from "./translate";
import {
    setFieldValidation,
    clearFormValidation,
    setFieldRequired,
    updateFormFieldRequiredStates,
    dismissFormNotifications,
    setFormMessage,
    forEachFormElement,
    removeRequiredFromInputIfHidden,
} from "./forms-util";
import { initGeneralNotifications } from "./general-notifications";
import stringSimilarity from "string-similarity";

// Fields to remember and pre-fill
const remember = [
    "vaccine_name",
    "vaccination_number",
    "lot_number",
    "date_of_vaccination",
    "agb_code",
    "selection_criterion",
    "allow_agb_code",
    "responsible_physician",
];

const switchableFields = ["bsn", "zorgnummer"];

const vaccineBatchFields = [
    "date_of_vaccination",
    "vaccine_name",
    "lot_number",
];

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
        let formElement = document.querySelector(
            "input[name=" + field + "],select[name=" + field + "]",
        );
        if (!formElement) continue;
        if (formElement.type === "radio") {
            setOldRadioInput(field, data);
            continue;
        }
        formElement.value = data;
        if (formElement.type === "checkbox") {
            formElement.checked = data === "on";
        }
    }
}

function setOldRadioInput(field, data) {
    Array.from(
        document.querySelectorAll("input[type=radio][name=" + field + "]"),
        (input) => (input.checked = false),
    );

    let input = document.getElementById(field + "_" + data);
    if (!input) return;
    input.checked = true;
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

    // Sanitize and Encrypt the form data
    const zkviMode =
        formData.type == "dossier" || formData.type == "dossier-manual-input";

    // Swap out the location dropdown data in case of bescas
    if (formData["type"] === "bescas") {
        formData["location"] = formData["location_bescas"];
    }

    // Ignore dropdown data for bescas
    delete formData["location_bescas"];

    // Validate the formData
    let errors = validateRecord(
        formData,
        form.vaccineProductNames.value,
        form.vaccinationBatches.value,
    );

    errors = errors ? errors : [];
    let backendErrors = [];

    // Only check extra values in the backend if the entire form is correct
    // to reduce backend calls
    if (!errors.length && formData["validate_agb_code_route"]) {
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
                // Since vaccination_booster is derived from vaccination_number,
                // any errors for it should be reported there.
                if (backendError.key === "vaccination_booster") {
                    backendError.key = "vaccination_number";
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
            setFieldValidation(form[key], error);
        });
        // Display extra error information about the submission
        const submitErrorBox = document.getElementById("submitError");
        if (submitErrorBox) {
            submitErrorBox.classList.remove("hidden");
            submitErrorBox.scrollIntoView();
        }
        form.reportValidity();
        return;
    }

    // Iterate through fields to remember
    for (const field of remember) {
        let formElement = document.querySelector(
            "input[name=" + field + "],select[name=" + field + "]",
        );

        if (!formElement) continue;

        let value = formElement.value;
        if (formElement.type === "radio") {
            let input = document.querySelector(
                "input[name=" + field + "]:checked",
            );
            if (!input) continue;
            value = input.value;
        }
        if (formElement.type === "checkbox") {
            value = formElement.checked ? "on" : null;
        }

        // Update local storage
        sessionStorage.setItem(field, value);
    }

    formData = sanitizeRecord(formData);
    const encryptedFormData = Object.assign({}, formData);
    const pubkey = parsePubkey(encryptedFormData.pubkey);
    const promises = encryptedFields.map(async (field) => {
        if (encryptedFormData[field] === undefined) {
            encryptedFormData[field] = "";
        }
        encryptedFormData[field] = await encryptValue(
            encryptedFormData[field],
            pubkey,
        );
    });

    Promise.all(promises)
        .then(() => {
            encryptedFormData["js_detected"] = "1";

            // Create duplicate form to set all encrypted values
            let newForm = document.createElement("form");
            newForm.id = "newForm";
            newForm.method = form.method;
            newForm.action = form.action;
            newForm.className = "hidden";
            document.body.appendChild(newForm);

            // Get encrypted data
            Object.keys(encryptedFormData).forEach((key) => {
                if (
                    key != "vaccineProductNames" &&
                    key != "vaccinationBatches"
                ) {
                    const field = document.createElement("input");
                    field.name = key;
                    field.value = encryptedFormData[key];

                    // Add new field to the duplicated form
                    newForm.appendChild(field);
                }
            });

            // Do the actual submit
            if (zkviMode) {
                delete encryptedFormData["vaccineProductNames"];
                delete encryptedFormData["vaccinationBatches"];
                submitDossier(newForm, encryptedFormData, formData);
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

    // Add submit handler for register vaccination form
    let registerVaccinationForm = document.forms["register-vaccination"];
    if (registerVaccinationForm) {
        // Update field required states
        updateFormFieldRequiredStates(registerVaccinationForm);

        // Dismiss previous success and errors upon changing values in form
        dismissFormNotifications(registerVaccinationForm);

        // Add event handlers for the type switch
        const typeElement =
            registerVaccinationForm.querySelector("#type-switcher");

        typeElement.addEventListener("input", function (event) {
            const selectedType = event.target.value;
            registerVaccinationForm.classList.remove.apply(
                registerVaccinationForm.classList,
                validTypes,
            );
            registerVaccinationForm.classList.add(selectedType);

            // Reset values from other 'hidden/switchable' fields after
            // changing the type, prevent validation from getting stuck
            for (const field of switchableFields) {
                if (registerVaccinationForm[field] && selectedType !== field) {
                    registerVaccinationForm[field].value = "";
                }
            }

            // Clear existing customValidation after switching types
            clearFormValidation(registerVaccinationForm);

            // Update field required states
            updateFormFieldRequiredStates(registerVaccinationForm);

            // Manually overwrite required states
            if (selectedType === "bescas") {
                // Manually set required to get an html5 error when empty, but dont validate in js
                document
                    .querySelector("#location_bescas")
                    .setAttribute("required", "");
                // Disable form validation because field is not visible, and will be manually set later
                document.querySelector("#location").removeAttribute("required");
            }
        });

        // Submit handler
        registerVaccinationForm.addEventListener(
            "submit",
            submitRegisterVaccination,
        );

        registerEventListenerForSuggestingSimilarLotNumber(
            registerVaccinationForm,
        );

        registerVaccinationForm.addEventListener("input", function (event) {
            // Clear validation message on field when user changes it
            if (vaccineBatchFields.indexOf(event.target.name) !== -1) {
                vaccineBatchFields.forEach((field) => {
                    setFieldValidation(registerVaccinationForm[field], "");
                });
            } else {
                setFieldValidation(event.target, "");
            }
        });

        registerVaccinationForm["allow_agb_code"].addEventListener(
            "click",
            function () {
                // Reset html5 validation so it does not block form submit
                document.querySelector("#agb_code").setCustomValidity("");
            },
        );
    }

    // Add submit handler for register vaccination form
    let registerVaccinationFormNew = document.forms["register-vaccination-new"];
    if (registerVaccinationFormNew) {
        const personalInformationFieldset =
            registerVaccinationFormNew.querySelector(
                "#personal-information-fieldset",
            );
        const vaccinationFieldset = registerVaccinationFormNew.querySelector(
            "#vaccination-fieldset",
        );

        // Fieldsets
        const repeatVaccinationQuestionFieldset =
            registerVaccinationFormNew.querySelector(
                "#repeat-vaccination-question-fieldset",
            );

        const vaccinationNumberFieldset =
            registerVaccinationFormNew.querySelector(
                "#vaccination-number-fieldset",
            );
        const boosterNumberFieldset = registerVaccinationFormNew.querySelector(
            "#booster-number-fieldset",
        );
        const applicatorFieldset = registerVaccinationFormNew.querySelector(
            "#applicator-fieldset",
        );
        const noteFieldset =
            registerVaccinationFormNew.querySelector("#note-fieldset");
        //

        // Add event handlers for the type switch
        const typeElement =
            registerVaccinationFormNew.querySelector("#type-switcher");

        typeElement.addEventListener("input", (event) => {
            vaccinationRegistrationShowFieldsBasedOnType(
                registerVaccinationFormNew,
                event.target.value,
            );
            personalInformationFieldset.classList.remove("hidden");
            vaccinationFieldset.classList.remove("hidden");
        });

        // Share with RIVM
        const shareWithRivmFieldset = registerVaccinationFormNew.querySelector(
            "#type-share-with-rivm-switcher",
        );
        shareWithRivmFieldset.addEventListener("input", function (event) {
            const selectedType = event.target.value;
            let type = "";
            if (selectedType === "bescas") {
                type = "bescas";
            }
            if (selectedType === "no-opt-in") {
                type = "no-opt-in";
            }

            setOldRadioInput("type", type);
            setOldRadioInput("repeat_vaccination", "");
            vaccinationRegistrationShowFieldsBasedOnType(
                registerVaccinationFormNew,
                type,
            );

            // Show or hide type switcher
            if (selectedType === "yes") {
                typeElement.classList.remove("hidden");
                personalInformationFieldset.classList.add("hidden");
                vaccinationFieldset.classList.add("hidden");
            } else {
                typeElement.classList.add("hidden");
                personalInformationFieldset.classList.remove("hidden");
                vaccinationFieldset.classList.remove("hidden");
            }

            vaccinationNumberFieldset.classList.add("hidden");
            boosterNumberFieldset.classList.add("hidden");
            applicatorFieldset.classList.add("hidden");
            noteFieldset.classList.add("hidden");

            forEachFormElement(registerVaccinationFormNew, (field) => {
                removeRequiredFromInputIfHidden(field);
            });
        });

        repeatVaccinationQuestionFieldset.addEventListener(
            "input",
            function (event) {
                setOldRadioInput("vaccination_number", "");

                const selectedType = event.target.value;
                if (selectedType === "yes") {
                    vaccinationNumberFieldset.classList.add("hidden");
                    boosterNumberFieldset.classList.remove("hidden");
                }
                if (selectedType === "no") {
                    vaccinationNumberFieldset.classList.remove("hidden");
                    boosterNumberFieldset.classList.add("hidden");
                }
                if (selectedType === "unknown") {
                    setOldRadioInput("vaccination_number", 0);
                    vaccinationNumberFieldset.classList.add("hidden");
                    boosterNumberFieldset.classList.add("hidden");
                }
                noteFieldset.classList.remove("hidden");

                if (
                    registerVaccinationFormNew["share_with_rivm"].value ===
                    "yes"
                ) {
                    applicatorFieldset.classList.remove("hidden");
                } else {
                    applicatorFieldset.classList.add("hidden");
                }
            },
        );

        vaccinationRegistrationShowFieldsBasedOnType(
            registerVaccinationFormNew,
            "",
        );

        forEachFormElement(registerVaccinationFormNew, (field) => {
            removeRequiredFromInputIfHidden(field);
        });

        // Dismiss previous success and errors upon changing values in form
        dismissFormNotifications(registerVaccinationFormNew);

        // Submit handler
        registerVaccinationFormNew.addEventListener(
            "submit",
            submitRegisterVaccination,
        );

        registerEventListenerForSuggestingSimilarLotNumber(
            registerVaccinationFormNew,
        );

        registerVaccinationFormNew.addEventListener("input", function (event) {
            // Clear validation message on field when user changes it
            if (vaccineBatchFields.indexOf(event.target.name) !== -1) {
                vaccineBatchFields.forEach((field) => {
                    setFieldValidation(registerVaccinationFormNew[field], "");
                });
            } else {
                setFieldValidation(event.target, "");
            }
        });

        registerVaccinationFormNew["allow_agb_code"].addEventListener(
            "click",
            function () {
                // Reset html5 validation so it does not block form submit
                document.querySelector("#agb_code").setCustomValidity("");
            },
        );
    }

    // Add submit handler for csv file import
    let importVaccinationForm = document.querySelector("#import-vaccination");
    if (importVaccinationForm) {
        const csvFileInput = importVaccinationForm.querySelector("#csvfile");

        // Dismiss previous success and errors upon changing values in form
        dismissFormNotifications(importVaccinationForm);

        // Add change handler to when file gets added to the form input
        csvFileInput.addEventListener("change", async function (event) {
            // Get all the form data
            // PubKey, vaccinationBatches and vaccineProductNames
            let formData = normalizeRecord(getFormData(importVaccinationForm));
            onCsvUpload(event, formData);
        });

        importVaccinationForm["allow_agb_code"].addEventListener(
            "click",
            async function () {
                if (!csvFileInput.files.length) return;
                let formData = normalizeRecord(
                    getFormData(importVaccinationForm),
                );
                onCsvUpload({ target: csvFileInput }, formData);
            },
        );

        importVaccinationForm.addEventListener(
            "submit",
            function handleSubmit(event) {
                importRows(event, validatedRows);
                importVaccinationForm.querySelector("button").disabled = true;
            },
        );
    }

    // Add submit handler for csv file import
    let importDossierCsvForm = document.querySelector("#import-dossier-csv");
    if (importDossierCsvForm) {
        const csvFileInput = importDossierCsvForm.querySelector("#csvfile");

        // Dismiss previous success and errors upon changing values in form
        dismissFormNotifications(importDossierCsvForm);

        // Add change handler to when file gets added to the form input
        csvFileInput.addEventListener("change", function (event) {
            // Get all the form data
            // PubKey, vaccinationBatches and vaccineProductNames
            let formData = normalizeRecord(getFormData(importDossierCsvForm));
            onCsvUpload(event, formData);
        });

        importDossierCsvForm["allow_agb_code"].addEventListener(
            "click",
            function () {
                if (!csvFileInput.files.length) return;
                let formData = normalizeRecord(
                    getFormData(importDossierCsvForm),
                );
                onCsvUpload({ target: csvFileInput }, formData);
            },
        );

        importDossierCsvForm.addEventListener(
            "submit",
            function handleSubmit(event) {
                importRows(event, validatedRows);
                importDossierCsvForm.querySelector("button").disabled = true;
            },
        );
    }

    // Add dossier form
    let dossierForm = document.querySelector("#import-dossier");
    if (dossierForm) {
        dossierForm.addEventListener("submit", submitRegisterVaccination);

        // Dismiss previous success and errors upon changing values in form
        dismissFormNotifications(dossierForm);

        const submitButton = document.querySelector("#submitDossier");
        // Add event listener for looking up names
        const requestDataButton = document.querySelector("#requestData");
        requestDataButton.addEventListener("click", function () {
            submitButton.dataset.bsn_data_requested = true;

            let formData = normalizeRecord(getFormData(dossierForm));
            const zkviPubkey = parsePubkey(formData.zkviPubKey);
            const bsn = formData["bsn"];
            const date_of_birth = formData["date_of_birth"];
            if (!bsn) {
                setFieldValidation(
                    dossierForm["bsn"],
                    __("This is a required field"),
                );
            }

            if (!date_of_birth) {
                setFieldValidation(
                    dossierForm["date_of_birth"],
                    __("This is a required field"),
                );
            }

            if (date_of_birth && bsn) {
                // TODO handle error
                requestNameData(
                    dossierForm,
                    bsn,
                    date_of_birth,
                    zkviPubkey,
                ).catch(console.error);
            }
        });

        // Add event listener for submitting form
        submitButton.addEventListener("click", function () {
            let formData = normalizeRecord(getFormData(dossierForm));
            if (
                !submitButton.dataset.bsn_data_requested &&
                !formData["first_name"]
            ) {
                const bsnLookupStatus = document.getElementById(
                    "bsn_lookup_status_text",
                );

                setFormMessage(
                    bsnLookupStatus,
                    __(
                        "In order to submit the form you have to retrieve the name first",
                    ),
                );
                requestDataButton.scrollIntoView();
            }
        });

        const printButton = document.querySelector("#executePrint");
        printButton.addEventListener("click", function () {
            window.print();
        });

        warnOldDateOfVaccination(dossierForm);

        dossierForm.addEventListener("input", function (event) {
            setFieldValidation(event.target, "");
        });

        // Fieldsets
        const repeatVaccinationQuestionFieldset = dossierForm.querySelector(
            "#repeat-vaccination-question-fieldset",
        );

        const vaccinationNumberFieldset = dossierForm.querySelector(
            "#vaccination-number-fieldset",
        );

        const boosterNumberFieldset = dossierForm.querySelector(
            "#booster-number-fieldset",
        );

        repeatVaccinationQuestionFieldset.addEventListener(
            "input",
            function (event) {
                setOldRadioInput("vaccination_number", "");

                const selectedType = event.target.value;
                if (selectedType === "yes") {
                    vaccinationNumberFieldset.classList.add("hidden");
                    boosterNumberFieldset.classList.remove("hidden");
                }
                if (selectedType === "no") {
                    vaccinationNumberFieldset.classList.remove("hidden");
                    boosterNumberFieldset.classList.add("hidden");
                }
                if (selectedType === "unknown") {
                    setOldRadioInput("vaccination_number", 0);
                    vaccinationNumberFieldset.classList.add("hidden");
                    boosterNumberFieldset.classList.add("hidden");
                }
            },
        );
    }

    let dossierImportVaccinationForm = document.querySelector(
        "#import-dossier-vaccination",
    );
    if (dossierImportVaccinationForm) {
        dossierImportVaccinationForm.addEventListener(
            "submit",
            submitRegisterVaccination,
        );

        // Dismiss previous success and errors upon changing values in form
        dismissFormNotifications(dossierImportVaccinationForm);

        const qrCodeField = document.querySelector("#qr_code_or_dossier_id");

        warnOldDateOfVaccination(dossierImportVaccinationForm);
        registerEventListenerForSuggestingSimilarLotNumber(
            dossierImportVaccinationForm,
        );

        dossierImportVaccinationForm.addEventListener("input", (event) => {
            if (event.target == qrCodeField) {
                parseQrCodeOrDossierId(event);
            } else {
                setFieldValidation(event.target, "");
            }
        });

        const vaccineNameField = document.getElementById("vaccine_name");
        vaccineNameField.addEventListener("change", () => {
            // Reset the lot number validation
            const lotNumberField = document.getElementById("lot_number");
            setFieldValidation(lotNumberField, "");
        });
    }

    const showTempPassword = document.querySelector("#tempPasswordButton");
    if (showTempPassword) {
        showTempPassword.addEventListener("click", showtemporaryPassword);
    }

    // Set old input data in fields
    setOldInputs();

    // Initialize general notifications
    initGeneralNotifications();
};

const vaccinationRegistrationShowFieldsBasedOnType = function (
    form,
    selectedType,
) {
    form.classList.remove.apply(form.classList, validTypes);
    if (selectedType && selectedType.length > 0) {
        form.classList.add(selectedType);
    }

    // Reset values from other 'hidden/switchable' fields after
    // changing the type, prevent validation from getting stuck
    for (const field of switchableFields) {
        if (form[field] && selectedType !== field) {
            form[field].value = "";
        }
    }

    // Clear existing customValidation after switching types
    clearFormValidation(form);

    // Update field required states
    updateFormFieldRequiredStates(form);

    // Set extra required fields
    setFieldRequired(form["type"], true);
    setFieldRequired(form["share_with_rivm"], true);
    setFieldRequired(form["repeat_vaccination"], true);
    setFieldRequired(form["vaccination_number"], true);

    // Manually overwrite required states
    if (selectedType === "bescas") {
        // Manually set required to get an html5 error when empty, but dont validate in js
        setFieldRequired(form["location_bescas"], true);
        // Disable form validation because field is not visible, and will be manually set later
        setFieldRequired(form["location"], false);
    } else if (selectedType === "no-opt-in") {
        // Disable form validation because field is not visible
        setFieldRequired(form["location"], false);
    }
};

const warnOldDateOfVaccination = function (form) {
    // Add event handlers for the date of vaccination field
    const dateOfVaccinationElement = form.querySelector("#date_of_vaccination");

    const dateOfVaccinationMaxDaysOld = parseInt(
        form.querySelector("#date_of_vaccination_max_days_old").value,
    );

    if (dateOfVaccinationMaxDaysOld) {
        const warningElement =
            dateOfVaccinationElement.parentNode.querySelector(".warning");
        warningElement.innerHTML =
            "<span>" +
            __("Warning") +
            ":</span> " +
            __("Date of vaccination was more than :days days in the past", {
                days: dateOfVaccinationMaxDaysOld,
            });

        dateOfVaccinationElement.addEventListener("input", function (event) {
            const date_of_vaccination = new Date(
                date(event.target.value), // Normalize date
            );

            const now = new Date();
            const maxDaysOldDate = new Date(
                new Date().setDate(now.getDate() - dateOfVaccinationMaxDaysOld),
            );

            if (!warningElement) return;
            if (date_of_vaccination < maxDaysOldDate) {
                warningElement.classList.remove("hidden");
            } else {
                warningElement.classList.add("hidden");
            }
        });
    }
};

const registerEventListenerForSuggestingSimilarLotNumber = function (form) {
    const lotNumberElement = form.querySelector("#lot_number");
    const vaccineNameField = form.querySelector("#vaccine_name");
    const vaccineNames = JSON.parse(form.vaccineProductNames.value);

    const batches = vaccinationBatches();
    const lotNumbers = [];
    for (let batch of batches) {
        lotNumbers.push(batch.lot_number);
    }

    const warningElement =
        lotNumberElement.parentNode.querySelector(".warning");
    if (!warningElement) return;

    vaccineNameField.addEventListener("change", () => {
        const lotNumber = lotNumberElement.value;

        showSuggestionsForBatchNumberField(
            lotNumber,
            lotNumbers,
            batches,
            vaccineNames,
            warningElement,
            vaccineNameField,
        );
    });

    lotNumberElement.addEventListener("input", function (event) {
        const lotNumber = event.target.value;

        showSuggestionsForBatchNumberField(
            lotNumber,
            lotNumbers,
            batches,
            vaccineNames,
            warningElement,
            vaccineNameField,
        );
    });
};

const showSuggestionsForBatchNumberField = function (
    lotNumber,
    lotNumbers,
    batches,
    vaccineNames,
    warningElement,
    vaccineNameField,
) {
    let warningMessage = "";
    warningMessage = suggestVaccineNameBasedOnLotNumber(
        lotNumber,
        batches,
        vaccineNames,
        vaccineNameField,
    );
    if (warningMessage) {
        setWarningMessage(warningElement, warningMessage);
        return;
    }

    warningMessage = suggestSimilarLotNumber(lotNumber, lotNumbers);
    if (warningMessage) {
        setWarningMessage(warningElement, warningMessage);
        return;
    }

    warningElement.classList.add("hidden");
};

const suggestVaccineNameBasedOnLotNumber = function (
    lotNumber,
    batches,
    vaccineNames,
    vaccineNameField,
) {
    const batch = batches.find((batch) => batch.lot_number === lotNumber);
    if (batch === undefined) {
        return;
    }

    const selectedVaccineName =
        vaccineNameField.options[vaccineNameField.selectedIndex].value;
    if (selectedVaccineName === batch.product_name) {
        return;
    }

    return __(
        'This lot number isn\'t valid for the vaccine you have chosen. Perhaps you meant to choose ":vaccineName" instead?',
        {
            vaccineName: vaccineNames[batch.product_name] || "",
        },
    );
};

const suggestSimilarLotNumber = function (lotNumber, lotNumbers) {
    const result = stringSimilarity.findBestMatch(lotNumber, lotNumbers);
    if (result.bestMatch.rating === 1) {
        // We found an exact match
        return;
    }

    if (result.bestMatch.rating <= 0.5) {
        // Anything under 0.5 should not be considered similar, to avoid wrong suggestion
        return;
    }

    // We found a similar lot number, suggest it
    return __("Lot number incorrect. Did you mean: :lotNumber?", {
        lotNumber: result.bestMatch.target,
    });
};

const setWarningMessage = function (warningElement, message) {
    warningElement.innerHTML = "<span>" + __("Warning") + ":</span> " + message;
    warningElement.classList.remove("hidden");
};
