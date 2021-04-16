import { getFormData, getXSRFToken } from "./util";
import QRious from "qrious";
import { normalizeRecord } from "./normalize";
import trans from "./translate";
import {
    encryptValue,
    generateKeyPair,
    decryptValue,
    toHex,
} from "./encryption";

function setFailedRequestMessage(nameStatusElement, message) {
    const spanText = nameStatusElement.querySelector(".text");
    spanText.innerHTML = message;
    nameStatusElement.classList.remove("hidden");
}

export const parseQrCode = (event) => {
    const qrCodeData = event.target.value;
    let parsedQrData = null;
    const failedPreview = document.getElementById("confirm_name_failed");
    const namePreview = document.getElementById("confirm_name");
    try {
        parsedQrData = JSON.parse(qrCodeData);
    } catch (error) {
        setFailedRequestMessage(failedPreview, trans("Failed to read Qr code"));
        return;
    }
    if (!parsedQrData.dossier_id || !parsedQrData.label) {
        setFailedRequestMessage(failedPreview, trans("Failed to read Qr code"));
        return;
    } else if (parsedQrData) {
        failedPreview.classList.add("hidden");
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
    }
};

export const requestNameData = async (form, bsn, date_of_birth, pubkey) => {
    bsn = await encryptValue(bsn, pubkey);
    date_of_birth = await encryptValue(date_of_birth, pubkey);
    const pair = await generateKeyPair();

    const token = getXSRFToken();
    return await fetch(form.action + "/lookup", {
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
    }).then(async (response) => {
        const nameStatusElement = document.getElementById("name_status_text");

        if (response.status != 200) {
            setFailedRequestMessage(
                nameStatusElement,
                trans("Request name details failed")
            );
            return;
        }

        const content = await response.json();
        if (content.errors) {
            setFailedRequestMessage(
                nameStatusElement,
                trans("Request name details failed")
            );
            return;
        }

        nameStatusElement.classList.add("hidden");

        const names = {
            result_first_name: "firstNames",
            result_prefix_surname: "prefixSurname",
            result_surname: "surname",
            result_location: "location",
        };

        // Add decrypted names to view
        Object.keys(names).forEach(async (key) => {
            let decryptedName = await decryptValue(
                content[names[key]],
                pair.publicKey,
                pair.privateKey
            );
            decryptedName = String.fromCharCode(...decryptedName);
            document.getElementById(key).innerHTML = decryptedName;
            if (key == "result_location") {
                document.getElementById("location").value = decryptedName;
            }
        });
    });
};

export const submitDossier = async (form, formData, otherForm) => {
    delete formData["vaccineProductNames"];
    delete formData["vaccinationBatches"];

    const token = getXSRFToken();
    await fetch(form.action, {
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
        body: JSON.stringify(formData),
    }).then(async (response) => {
        if (response.status != 200) {
            // TODO handle server failure
            return;
        }

        const previousFormData = normalizeRecord(getFormData(otherForm));
        ["first_name", "prefix_surname", "surname"].forEach((key) => {
            previousFormData[key] = document.getElementById(
                "result_" + key
            ).innerHTML;
        });

        document.getElementById("create").hidden = true;
        document.getElementById("print").classList = [];

        const data = await response.json();
        previousFormData["dossier_id"] = data.dossierId;
        Object.keys(previousFormData).forEach((key) => {
            const element = document.getElementById(`confirm_${key}`);
            if (element) {
                let previousValue = previousFormData[key];
                if (previousValue == "on") {
                    previousValue = trans("Yes");
                }
                element.innerHTML = previousValue;
            }
        });

        new QRious({
            element: document.getElementById("qr"),
            size: 200,
            value: JSON.stringify({
                dossier_id: data.dossierId,
                lot_number: previousFormData["lot_number"],
                date_of_vaccination: previousFormData["date_of_vaccination"],
                vaccination_number: previousFormData["vaccination_number"],
                selection_criterion: previousFormData["selection_criterion"],
                vaccine_name: previousFormData["vaccine_name"],
                location: previousFormData["location"],
                label: `${previousFormData["first_name"]} ${previousFormData["prefix_surname"]} ${previousFormData["surname"]}`,
            }),
        });
    });
};
