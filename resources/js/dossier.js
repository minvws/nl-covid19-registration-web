import QRious from "qrious";
import { getXSRFToken } from "./util";
import { normalizeQrJson } from "./normalize";
import { validateOne } from "./validate";
import __ from "./translate";
import {
    encryptValue,
    generateKeyPair,
    decryptValue,
    toHex,
} from "./encryption";
import { setFormMessage, setFieldValidation } from "./forms-util";

/**
 * @param {Event} event
 */
export const parseQrCodeOrDossierId = (event) => {
    const form = event.target.closest("form");
    const errorElement = form.querySelector("#qr_code_or_dossier_id_error");
    const successElement = form.querySelector("#qr_scan_success");
    const confirmElement = form.querySelector("#qr_confirm");
    const dossierIdElement = form.dossier_id;
    errorElement.classList.add("hidden");
    successElement.classList.add("hidden");
    confirmElement.classList.add("hidden");

    let data = event.target.value;

    if (!data) return;

    const maybeJson = /{\s*"/.test(data);

    if (!maybeJson) {
        dossierIdElement.value = data;
        const error = validateOne(data, ["required", "base32", "minLength:6"]);
        if (error) {
            setFormMessage(errorElement, error);
        }
        return;
    }

    try {
        data = JSON.parse(normalizeQrJson(data));
        if (!data.dossier_id || !data.label) {
            throw new Error("Incomplete QR-code data");
        }
    } catch (error) {
        console.error(error);
        setFormMessage(
            errorElement,
            __(
                "Please enter a dossier ID or scan a dossier QR code. Make sure the field is empty before scanning the code."
            )
        );
        return;
    }

    form.querySelector("#confirm_dossier_id").innerText = data.dossier_id;
    form.querySelector("#confirm_name").innerText = data.label;
    [
        "dossier_id",
        "date_of_vaccination",
        "vaccine_name",
        "location",
        "lot_number",
        "vaccination_number",
        "selection_criterion",
    ].forEach((field) => {
        if (form[field] && data[field]) {
            form[field].value = data[field];
        }
    });
    confirmElement.classList.remove("hidden");
    setFormMessage(successElement, __("QR scan successful."));
};

function generateDossierResults(dossiers) {
    const dossiersResults = document.getElementById("result_dossiers");
    dossiersResults.innerHTML = "";
    dossiers.forEach((dossier) => {
        const dossierTemplate = document.getElementById(
            "result_dossiers_template"
        );
        let newDossier = dossierTemplate.content.cloneNode(true);
        const first_vaccination_date = newDossier.querySelector(
            ".first_vaccination_text"
        );
        const second_vaccination_date = newDossier.querySelector(
            ".second_vaccination_text"
        );
        const lot_number_text = newDossier.querySelector(".lot_number_text");
        const vaccine_name_text =
            newDossier.querySelector(".vaccine_name_text");
        const notes_text = newDossier.querySelector(".notes_text");
        first_vaccination_date.innerHTML = dossier.first_vaccination;
        second_vaccination_date.innerHTML = dossier.second_vaccination;
        lot_number_text.innerHTML = dossier.lot_number;
        vaccine_name_text.innerHTML = dossier.vaccine_name;
        notes_text.innerHTML = dossier.note;

        dossiersResults.appendChild(newDossier);
    });
}

export const requestNameData = async (form, bsn, date_of_birth, pubkey) => {
    const idCardPreview = document.getElementById("id_card_preview");
    const previousDossiers = document.getElementById("previous_dossiers");
    const bsnField = document.getElementById("bsn");
    const bsnLookupStatus = document.getElementById("bsn_lookup_status_text");
    const manualInputRequired = document.getElementById(
        "manual_input_required_text"
    );
    const incompleteRecord = document.getElementById("incomplete_record_text");

    setFieldValidation(bsnField, "");
    setFormMessage(bsnLookupStatus, "");
    setFormMessage(manualInputRequired, "");
    setFormMessage(incompleteRecord, "");
    setManualInputEnabled(form, false);
    idCardPreview.classList.add("hidden");
    previousDossiers.classList.add("hidden");

    bsn = await encryptValue(bsn, pubkey);
    date_of_birth = await encryptValue(date_of_birth, pubkey);
    const pair = await generateKeyPair();

    const token = getXSRFToken();
    const response = await fetch(form.action + "/lookup", {
        credentials: "same-origin",
        headers: token
            ? {
                  "Content-Type": "application/json",
                  "X-Requested-With": "XMLHttpRequest",
                  "X-XSRF-TOKEN": token,
              }
            : {
                  "Content-Type": "application/json",
                  "X-Requested-With": "XMLHttpRequest",
              },
        method: "POST",
        body: JSON.stringify({
            bsn: bsn,
            date_of_birth: date_of_birth,
            pubkey: toHex(pair.publicKey),
        }),
    });

    if (response.status == 404) {
        setFieldValidation(bsnField, __("This BSN could not be found"));
        return;
    }

    if (response.status != 200) {
        setFormMessage(
            manualInputRequired,
            __(
                response.status >= 500
                    ? "We failed to retrieve name details due to a technical error. Please try again or provide the details manually."
                    : "The date of birth does not match the one on record. Please check it and try again. If the problem persists, please provide the details manually."
            )
        );
        setManualInputEnabled(form, true);
        return;
    }

    const content = await response.json();
    if (content.errors) {
        if (content.message) {
            console.error(content.message);
        }
        setFormMessage(
            manualInputRequired,
            __(
                "We failed to retrieve name details due to a technical error. Please try again or provide the details manually."
            )
        );
        setManualInputEnabled(form, true);
        return;
    }

    const names = {
        result_first_name: "first_name",
        result_prefix_surname: "prefix_surname",
        result_surname: "surname",
        result_location: "location",
        result_dossiers: "dossiers",
        result_bsn_external: "bsn_external",
    };

    // Unhide ID card preview
    idCardPreview.classList.remove("hidden");

    // Add decrypted names to view
    for (const key of Object.keys(names)) {
        const decryptedName = await decryptValue(
            content[names[key]],
            pair.publicKey,
            pair.privateKey
        );
        const item = document.getElementById(key);
        if (item) {
            if (key == "result_dossiers") {
                const dossiers = JSON.parse(decryptedName);
                if (dossiers && dossiers.length) {
                    previousDossiers.classList.remove("hidden");
                    generateDossierResults(dossiers);
                }
            } else {
                item.innerHTML = decryptedName;
            }
        }

        // Also update the form with the location and surname
        if (
            key == "result_location" ||
            key == "result_surname" ||
            key == "result_first_name" ||
            key == "result_prefix_surname" ||
            key == "result_bsn_external"
        ) {
            if (decryptedName) {
                document.getElementById(names[key]).value = decryptedName;
            } else if (key == "result_prefix_surname") {
                // Not everybody has a prefix surname
                document.getElementById(names[key]).value = "";
            } else {
                setFormMessage(
                    incompleteRecord,
                    __(
                        "The following data may be incomplete. In that case, checking the BSN and date of birth is sufficient."
                    )
                );
            }
        }
    }
};

export const submitDossier = async (
    form,
    encryptedFormData,
    originalFormData
) => {
    const token = getXSRFToken();
    const response = await fetch(form.action, {
        credentials: "same-origin",
        headers: token
            ? {
                  "Content-Type": "application/json",
                  "X-Requested-With": "XMLHttpRequest",
                  "X-XSRF-TOKEN": token,
              }
            : {
                  "Content-Type": "application/json",
                  "X-Requested-With": "XMLHttpRequest",
              },
        method: "POST",
        body: JSON.stringify(encryptedFormData),
    });

    if (response.status != 200) {
        console.error("Request failed");
        // TODO handle server failure
        return;
    }

    ["first_name", "prefix_surname"].forEach((key) => {
        const valueFromIdPreview = document.getElementById(
            "result_" + key
        ).innerText;
        if (valueFromIdPreview) {
            originalFormData[key] = valueFromIdPreview;
        }
    });

    document.getElementById("create").classList.add("hidden");
    document.getElementById("print").classList.remove("hidden");

    const data = await response.json();
    originalFormData["dossier_id"] = data.dossierId;
    Object.keys(originalFormData).forEach((key) => {
        const element = document.getElementById(`confirm_${key}`);
        if (element) {
            let previousValue = originalFormData[key];
            if (previousValue == "on") {
                previousValue = __("Yes");
            }
            element.innerHTML = previousValue;
        }
    });

    const name = [];
    if (originalFormData.first_name) name.push(originalFormData.first_name);
    if (originalFormData.prefix_surname)
        name.push(originalFormData.prefix_surname);
    if (originalFormData.surname) name.push(originalFormData.surname);

    new QRious({
        element: document.getElementById("qr"),
        size: 200,
        value: JSON.stringify({
            dossier_id: data.dossierId,
            date_of_vaccination: originalFormData["date_of_vaccination"],
            label: name.join(" "),
        }),
    });
};

/**
 * Toggle hidden state on .manual-input input wrappers in a form and toggle the
 * input's required attribute.
 * @param {HTMLFormElement} form
 * @param {boolean} enabled
 */
function setManualInputEnabled(form, enabled) {
    form.type.value = enabled ? "dossier-manual-input" : "dossier";
    for (const element of form.querySelectorAll(".manual-input")) {
        const input = element.querySelector("input");
        if (enabled) {
            element.classList.remove("hidden");
            if (input.id !== "prefix_surname") {
                input.setAttribute("required", "");
            }
        } else {
            element.classList.add("hidden");
            input.removeAttribute("required");
        }
    }
}
