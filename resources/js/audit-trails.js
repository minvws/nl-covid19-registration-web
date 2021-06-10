import { getXSRFToken } from "./util";
import { generateKeyPair, toHex, decryptValue } from "./encryption";
import __ from "./translate";

async function getResponseData(uuid, pubkey) {
    const token = getXSRFToken();
    return await fetch("/audit-trail-request/fetch/" + uuid, {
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

function populateTable(data, table) {
    const rowTemplate = document.getElementById("event-row-template");
    Object.keys(data).forEach((row) => {
        Object.keys(data[row]).forEach((action) => {
            const newRow = rowTemplate.content.cloneNode(true);
            const eventCodeElement = newRow.querySelector(".event-code");
            const actionCodeElement = newRow.querySelector(".action-code");
            const countElement = newRow.querySelector(".count");
            const failedCountElement = newRow.querySelector(".failed-count");

            eventCodeElement.innerText = row;
            actionCodeElement.innerText = action;
            countElement.innerText = data[row][action].count;
            failedCountElement.innerText = data[row][action].failed_count;

            table.querySelector("tbody").appendChild(newRow);
        });
    });
}

function renderAggregateData(data) {
    const aggregateData = data["aggregate"];
    const template = document.getElementById("aggregate-template");
    const aggregate = document.getElementById("aggregate");
    // make table per registrant
    Object.keys(aggregateData).forEach((registrant) => {
        const newTable = template.content.cloneNode(true);
        newTable.querySelector(".registrant-email").innerText = registrant;
        populateTable(aggregateData[registrant], newTable);
        aggregate.appendChild(newTable);
    });
}

function renderEventCodeLegend(eventCodeLegend) {
    // Populate the event code filter
    const eventCodeFilter = document.getElementById("audit-event-filter");
    const eventCodeLegendTemplate = document.getElementById(
        "legend-event-code-template"
    );
    const eventLegend = document.getElementById("event-legend");
    Object.keys(eventCodeLegend).forEach((eventCode) => {
        // Add new filter option to event dropdown
        const description = eventCodeLegend[eventCode];
        const newFilterOption = document.createElement("option");
        newFilterOption.value = eventCode;
        newFilterOption.innerText = description;
        eventCodeFilter.appendChild(newFilterOption);

        // Add table row to event code legend
        const eventCodeLegendRow =
            eventCodeLegendTemplate.content.cloneNode(true);
        eventCodeLegendRow.querySelector(".event").innerText = eventCode;
        eventCodeLegendRow.querySelector(".description").innerText =
            description;
        eventLegend.appendChild(eventCodeLegendRow);
    });
}

/**
 * Fetch encrypted response data from this audit request
 *
 * The browser will generate a keypair (private & public key) and
 * sends the public key to the backend to encrypt the response from the audit request.
 * Then the browser will decrypt the response again using 'decryptValue'
 */
export const fetchEncryptedAuditRequests = async () => {
    const container = document.getElementsByClassName("audit-request-view");
    if (!container) return;
    if (container.length == 0) return;
    let loadingElement = document.getElementById("loading");
    loadingElement.classList.remove("hidden");
    let noResultsElement = document.getElementById("no-results");
    let failedElement = document.getElementById("failed");
    let aggregateProcessingElement = document.getElementById(
        "aggregate-processing"
    );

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
    let decryptedAggregateInfo = null;
    let decryptedAggregate = null;

    // Check if we get a linked aggregate from backend
    if (response.aggregate) {
        decryptedAggregateInfo = await decryptValue(
            response.aggregate,
            pair.publicKey,
            pair.privateKey
        );
        decryptedAggregate = JSON.parse(decryptedAggregateInfo);
    }

    // Organisation type: aggregate = the response
    const decryptedResponse = JSON.parse(decryptedInfo);
    if (
        decryptedResponse["aggregate"] &&
        decryptedResponse["request_type"] == "organisation"
    ) {
        decryptedAggregate = decryptedResponse;
    }
    document.getElementById("page-result-amount").innerText =
        decryptedResponse.result.length;
    const templateRow = document.getElementById("audit-template-row");
    const results = document.getElementById("results");
    const count = decryptedResponse["count"];
    const auditTrailMore = document.querySelector("#audit-more-results");
    if (decryptedResponse["errors"]) {
        failedElement.classList.remove("hidden");
        failedElement.innerText = __(decryptedResponse["errors"]);
        return;
    }

    if (count == 0) {
        noResultsElement.classList.remove("hidden");
        loadingElement.classList.add("hidden");
        auditTrailMore.classList.add("hidden");
        return;
    }

    if (count < 1000) {
        // hide the load more button
        auditTrailMore.classList.add("hidden");
    }
    const inspectionContent = document.getElementById("content");
    inspectionContent.classList.remove("hidden");
    loadingElement.classList.add("hidden");

    const audits = decryptedResponse["result"];
    Object.keys(audits).forEach((vaccinationId) => {
        const currentAuditData = audits[vaccinationId];
        const event_code = currentAuditData["event_code"];
        const action_code = currentAuditData["action_code"];
        const created_at = currentAuditData["created_at"];
        const failed = currentAuditData["failed"];

        const newAuditTrailRow = templateRow.content.cloneNode(true);
        Object.assign(currentAuditData["request"], {
            event_code: event_code,
            action_code: action_code,
            created_at: created_at,
            failed: failed,
        });
        Object.keys(currentAuditData["request"]).forEach((requestKey) => {
            const detailsElement = newAuditTrailRow.querySelector(
                "." + requestKey
            );
            if (detailsElement) {
                let value = currentAuditData["request"][requestKey];
                if (requestKey == "failed") {
                    value = value == true ? __("Yes") : __("No");
                }
                detailsElement.innerText = value;
            }
        });
        results.querySelector("tbody").appendChild(newAuditTrailRow);
    });

    const resultContainer = document.getElementById("results-container");

    if (decryptedResponse.request_type != "organisation") {
        resultContainer.classList.remove("hidden");
    }
    if (decryptedAggregate) {
        renderAggregateData(decryptedAggregate);
    } else {
        aggregateProcessingElement.classList.remove("hidden");
    }

    // Decrypt and render the event code legend and filters
    let decryptedEventCodeLegend = await decryptValue(
        response.eventCodeLegend,
        pair.publicKey,
        pair.privateKey
    );
    decryptedEventCodeLegend = JSON.parse(decryptedEventCodeLegend);
    renderEventCodeLegend(decryptedEventCodeLegend);
};

function executeFilter(filters) {
    const filterResults = document.getElementById("filter-results");
    const result = document.getElementById("results");

    // Reset the filter table contents
    filterResults.querySelector("tbody").innerHTML = "";
    filterResults.classList.add("hidden");

    // Clone the rows to the filtered table
    // This is faster than hiding the rows directly in the loop
    const foundItems = [];
    for (var i = 1, row; (row = result.rows[i]); i++) {
        let matchCount = 0;
        for (var j = 0, cell; (cell = row.cells[j]); j++) {
            for (
                var filterIndex = 0;
                filterIndex < filters.length;
                filterIndex++
            ) {
                if (cell.innerText == filters[filterIndex]) {
                    matchCount++;
                }
            }
        }
        if (matchCount == filters.length) {
            foundItems.push(row.cloneNode(true));
        }
    }

    // Add the found items to the filtered table
    foundItems.forEach((item) => {
        filterResults.querySelector("tbody").appendChild(item);
    });

    // Visiblity updates
    result.classList.add("hidden");
    filterResults.classList.remove("hidden");
}

export const initAuditTrailFilters = async () => {
    const actionFilter = document.getElementById("audit-action-filter");
    const eventFilter = document.getElementById("audit-event-filter");
    const roleFilter = document.getElementById("audit-role-filter");

    if (!actionFilter) return;

    const filters = [actionFilter, eventFilter, roleFilter];

    filters.forEach((filter) => {
        filter.addEventListener("change", function () {
            const cleanedFilters = [];
            filters.forEach((currentFilter) => {
                if (currentFilter.value) {
                    cleanedFilters.push(currentFilter.value);
                }
            });

            executeFilter(cleanedFilters);
        });
    });
};
