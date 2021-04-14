import { getFormData, getXSRFToken } from "./util";
import QRious from "qrious";
import { normalizeRecord } from "./normalize";
import {
    encryptValue,
    generateKeyPair,
    decryptValue,
    toHex,
} from "./encryption";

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
        // data
        if (response.status != 200) {
            // Handle failed lookup
            return;
        }

        const content = await response.json();
        if (content.errors) {
            // TODO: add failure handle
            return;
        }

        const names = {
            result_first_name: "firstNames",
            result_prefix_surname: "prefixSurname",
            result_surname: "surname",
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
                element.innerHTML = previousFormData[key];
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
