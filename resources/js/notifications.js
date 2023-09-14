import { getXSRFToken } from "./util";
import { generateKeyPair, toHex, decryptValue } from "./encryption";

export const fetchNotifications = async (route, pubkey = null) => {
    const options = getRequestOptions(getXSRFToken(), pubkey);
    const response = await fetch(route, options);
    if (response.ok) {
        return response.json();
    }
    throw new Error(`${response.status} ${response.statusText}`);
};

const getRequestOptions = (XSRFToken, pubkey) => ({
    credentials: "same-origin",
    headers: XSRFToken
        ? {
              "X-Requested-With": "XMLHttpRequest",
              "X-XSRF-TOKEN": XSRFToken,
              "X-PUBKEY": pubkey,
          }
        : { "X-Requested-With": "XMLHttpRequest", "X-PUBKEY": pubkey },
});

function generateCsvNotifications(notifications, container) {
    // Get the templates for CSV notifications
    if (!container) return;
    const template = document.getElementById("notificationCsv");
    let newNotification = template.content.cloneNode(true);
    const templateRow = document.getElementById("notificationCsvRow");

    // Get the source information from the first notification
    let firstNotification = notifications[0];
    let source_filename = newNotification.querySelector(".source_filename");
    let import_link = newNotification.querySelector(".import_link");
    let registered_at = newNotification.querySelector(".registered_at");
    let source_submitted_at = newNotification.querySelector(
        ".source_submitted_at",
    );
    // Set the source information on the template
    source_filename.innerHTML = firstNotification.source_filename;
    source_submitted_at.innerHTML = firstNotification.source_submitted_at;
    registered_at.innerHTML = firstNotification.registered_at;
    if (firstNotification.source === "csv-dossier") {
        import_link.href = import_link.getAttribute("data-csv-dossier-link");
    }

    notifications.forEach((notification) => {
        // Make a new row for every notification
        let newRow = templateRow.content.cloneNode(true);
        let field_row = newRow.querySelector(".field_row");
        field_row.innerText = notification.source_row;

        let fieldReason = newRow.querySelector(".field_reasons");
        let field_resolved = newRow.querySelector(".field_resolved");
        field_resolved.setAttribute("name", notification.id);
        const notificationEntryTemplate =
            document.getElementById("notification-entry");
        Object.keys(notification.message).forEach(function (key) {
            const notificationRow =
                notificationEntryTemplate.content.cloneNode(true);
            const keyElement = notificationRow.querySelector(".key");
            keyElement.innerText = key;
            const messageElement = notificationRow.querySelector(".message");
            let messageText = notification.message[key];
            messageElement.innerText = messageText;
            if (messageText !== "") {
                fieldReason.appendChild(notificationRow);
            }
        });

        // Append new row to table
        newNotification.querySelector("tbody").appendChild(newRow);
    });
    container.appendChild(newNotification);
}

function generateNotifications(notifications, container) {
    // Get the templates for normal notifications
    const template = document.getElementById("notification");
    let newNotification = template.content.cloneNode(true);

    notifications.forEach((notification) => {
        let registered_at = newNotification.querySelector(".registered_at");
        registered_at.innerText = notification.registered_at;

        let user_name = newNotification.querySelector(".user_name");
        user_name.innerText = notification.user_name;

        const fieldReason = newNotification.querySelector(".notificationBody");
        const notificationEntryTemplate =
            document.getElementById("notification-entry");
        const fieldResolved = newNotification.querySelector(".field_resolved");
        fieldResolved.setAttribute("name", notification.id);
        fieldResolved.setAttribute(
            "id",
            fieldResolved.getAttribute("id") + "-" + notification.id,
        );
        const fieldResolvedLabel = newNotification.querySelector(
            ".field_resolved_label",
        );
        fieldResolvedLabel.setAttribute(
            "for",
            fieldResolvedLabel.getAttribute("for") + "-" + notification.id,
        );
        Object.keys(notification.message).forEach(function (key) {
            const notificationRow =
                notificationEntryTemplate.content.cloneNode(true);
            const keyElement = notificationRow.querySelector(".key");
            keyElement.innerText = key;
            const messageElement = notificationRow.querySelector(".message");
            let messageText = notification.message[key];
            messageElement.innerText = messageText;
            if (messageText !== "") {
                fieldReason.appendChild(notificationRow);
            }
        });
    });
    container.appendChild(newNotification);
}

function addNotifications(notifications, container) {
    if (notifications[0].source_filename) {
        generateCsvNotifications(notifications, container);
        return;
    }
    generateNotifications(notifications, container);
}

/**
 * Adds Ids of the user resolved notifications to the form
 */
function updateResolvedIds(form) {
    let resolvedIdsInput = form["resolvedIds"];

    // Get current selected ids
    let resolvedIds = resolvedIdsInput.value
        ? JSON.parse(resolvedIdsInput.value)
        : [];

    // Loop through every checkbox
    Array.from(form.getElementsByClassName("field_resolved")).forEach(
        function (checkbox) {
            const currentIndex = resolvedIds.indexOf(checkbox.name);
            if (checkbox.checked) {
                // Add new id to selected array
                if (currentIndex === -1) resolvedIds.push(checkbox.name);
            } else {
                // Remove existing array
                if (currentIndex !== -1) resolvedIds.splice(currentIndex);
            }
        },
    );
    // Toggle the resolved button
    form.querySelector("button").disabled = !resolvedIds.length;
    // Save selected ids in the resolvedInput field
    resolvedIdsInput.value = JSON.stringify(resolvedIds);
}

/**
 * Checks all checkboxes in the notification table
 * Event callback from the resolveAll checkbox for csv notifications
 */
function selectAll(form) {
    Array.from(form.getElementsByClassName("field_resolved")).forEach(
        function (checkbox) {
            checkbox.checked = form["resolveAll"].checked;
        },
    );
    updateResolvedIds(form);
}

/**
 * Fetch encrypted notifications from backend
 *
 * The browser will generate a keypair (private & public key) and
 * sends the public key to the backend to encrypt the message from the notification.
 * Then the browser will decrypt the message again using 'decryptValue'
 */
export const fetchEncryptedNotifications = async () => {
    const myContainer = document.getElementById("myNotificationContainer");
    if (!myContainer) return;

    const container = document.getElementById("notificationContainer");
    if (!container) return;

    let loadingElement = document.getElementById("loading");
    loadingElement.classList.remove("hidden");

    let loggedInUserId = parseInt(
        document.getElementById("loggedInUserId").value,
    );

    const pair = await generateKeyPair();
    const notifications = await fetchNotifications(
        "/notifications/fetch",
        toHex(pair.publicKey),
    );
    const myDecryptedNotifications = {};
    const decryptedNotifications = {};
    for (let key = 0; key < notifications.notifications.length; key++) {
        const notification = notifications.notifications[key];
        notification.message = JSON.parse(
            await decryptValue(
                notification.message,
                pair.publicKey,
                pair.privateKey,
            ),
        );
        // For csv notifications use the file name and the submitted_at date to group the notifications
        // For non csv notifications use the key to keep the sorting
        let groupedLabel = notification.source_filename
            ? notification.source_filename + notification.source_submitted_at
            : key;

        if (loggedInUserId === notification.user_id) {
            if (!(groupedLabel in myDecryptedNotifications)) {
                myDecryptedNotifications[groupedLabel] = [];
            }
            myDecryptedNotifications[groupedLabel].push(notification);
        } else {
            if (!(groupedLabel in decryptedNotifications)) {
                decryptedNotifications[groupedLabel] = [];
            }
            decryptedNotifications[groupedLabel].push(notification);
        }
    }
    if (Object.keys(myDecryptedNotifications).length) {
        Object.keys(myDecryptedNotifications).forEach(function (groupedLabel) {
            addNotifications(
                myDecryptedNotifications[groupedLabel],
                myContainer,
            );
        });
    } else {
        const emptyConfirmation =
            myContainer.getElementsByClassName("confirmation")[0];
        emptyConfirmation.classList.remove("hidden");
    }

    if (Object.keys(decryptedNotifications).length) {
        Object.keys(decryptedNotifications).forEach(function (groupedLabel) {
            addNotifications(decryptedNotifications[groupedLabel], container);
        });
    } else {
        const emptyConfirmation =
            container.getElementsByClassName("confirmation")[0];
        emptyConfirmation.classList.remove("hidden");
    }

    loadingElement.classList.add("hidden");

    if (Object.keys(myDecryptedNotifications).length) {
        document.getElementById("myNotificationHeader").focus();
    } else if (Object.keys(decryptedNotifications).length) {
        document.getElementById("notificationHeader").focus();
    }

    // Add change handler for 'resolved' checkbox
    Array.from(document.forms).forEach(function (form) {
        form.addEventListener("change", function () {
            updateResolvedIds(form);
        });
        if (form["resolveAll"]) {
            form["resolveAll"].addEventListener("change", function () {
                selectAll(form);
            });
        }
    });
};
