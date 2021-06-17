import { getXSRFToken } from "./util";
import { generateKeyPair, toHex, decryptValue } from "./encryption";
import __ from "./translate";
import { setFieldValidation } from "./forms-util";
import { vaccinationBatches } from "./normalize";
const batches = vaccinationBatches();
const fieldNames = [
    "bsn",
    "date_of_birth",
    "vaccine_name",
    "lot_number",
    "reason",
];

async function getResponseData(uuid, pubkey) {
    const token = getXSRFToken();
    return await fetch("/inspection-requests/fetch/" + uuid, {
        credentials: "same-origin",
        headers: {
            "Content-Type": "application/json",
            "X-Requested-With": "XMLHttpRequest",
            "X-XSRF-TOKEN": token,
            "X-PUBKEY": pubkey,
        },
        method: "GET",
    }).then((response) => {
        return response.json();
    });
}

function capitalizeFirstLetter(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
}

/**
 * Fetch encrypted response data from this inspection request
 *
 * The browser will generate a keypair (private & public key) and
 * sends the public key to the backend to encrypt the response from the inspection request.
 * Then the browser will decrypt the response again using 'decryptValue'
 */
export const fetchEncryptedInspectionRequests = async () => {
    const container = document.getElementsByClassName(
        "inspection-request-view"
    );
    if (!container) return;
    if (container.length == 0) return;
    let loadingElement = document.getElementById("loading");
    loadingElement.classList.remove("hidden");
    let noResultsElement = document.getElementById("no-results");

    const pair = await generateKeyPair();
    const response = await getResponseData(
        container[0].id,
        toHex(pair.publicKey)
    );
    const decryptedInfo = await decryptValue(
        response.response,
        pair.publicKey,
        pair.privateKey
    );
    const decryptedResponse = JSON.parse(decryptedInfo);
    const template = document.getElementById("vaccination-template");
    const templateRow = document.getElementById("vaccination-template-row");
    const results = document.getElementById("results");
    let failedElement = document.getElementById("failed");

    if (decryptedResponse["errors"]) {
        failedElement.classList.remove("hidden");
        failedElement.innerText = __(decryptedResponse["errors"]);
        loadingElement.classList.add("hidden");
        return;
    }

    if (decryptedResponse["count"] == 0) {
        noResultsElement.classList.remove("hidden");
        loadingElement.classList.add("hidden");
        return;
    }
    const inspectionContent = document.getElementById("content");
    inspectionContent.classList.remove("hidden");
    loadingElement.classList.add("hidden");

    Object.keys(decryptedResponse).forEach((key) => {
        if (key == "result") {
            const vaccinations = decryptedResponse[key];
            Object.keys(vaccinations).forEach((vaccinationId) => {
                const currentVaccinationData = vaccinations[vaccinationId];
                const newVaccination = template.content.cloneNode(true);
                Object.keys(currentVaccinationData).forEach(
                    (vaccinationKey) => {
                        const newVaccinationRow =
                            templateRow.content.cloneNode(true);
                        const keyElement =
                            newVaccinationRow.querySelector(".key");
                        const detailsElement =
                            newVaccinationRow.querySelector(".details");
                        let key = capitalizeFirstLetter(
                            vaccinationKey.replaceAll("_", " ")
                        );
                        if (key == "First vaccination")
                            key = "First vaccination date";
                        if (key == "Second vaccination")
                            key = "Second vaccination date";
                        keyElement.innerText = __(key);
                        let value = currentVaccinationData[vaccinationKey];
                        if (value && vaccinationKey == "validated")
                            value = "Yes";
                        if (!value && vaccinationKey == "validated")
                            value = "No";
                        detailsElement.innerText = __(value);

                        newVaccination
                            .querySelector("tbody")
                            .appendChild(newVaccinationRow);
                    }
                );

                results.appendChild(newVaccination);
            });
        }
    });
};

export async function initializeInspectionRequestForm(form) {
    form.addEventListener("input", function (event) {
        setFieldValidation(event.target, "");
    });

    selectFields(form).then((fields) => {
        const { vaccine_name, lot_number } = fields;
        vaccine_name.addEventListener("change", (e) =>
            handleVaccineNameChange(e.target, lot_number)
        );
        lot_number.addEventListener("change", (e) =>
            handleLotNumberChange(e.target, vaccine_name)
        );

        return fields;
    });
}

function handleVaccineNameChange(select, lotNumberSelect) {
    const options = lotNumberSelect.querySelectorAll("option");
    options.forEach(
        (option) => option.index > 0 && lotNumberSelect.remove(option.index)
    );

    batches.map((batch) => {
        const lotNumber = batch.lot_number;
        if (select.value === batch.product_name || select.value === "") {
            lotNumberSelect.add(new Option(lotNumber, lotNumber));
        }
    });
}

function handleLotNumberChange(select, vaccineNameSelect) {
    batches.map((batch) => {
        if (select.value === batch.lot_number) {
            vaccineNameSelect.value = batch.product_name;
        }
    });
}

async function selectFields(form) {
    const fields = {};
    fieldNames.map((name) => {
        const field = form.querySelector(`[name="${name}"]`);
        if (!field) {
            throw Error(`Missing form field ${name}`);
        }

        fields[name] = field;
    });
    return fields;
}
