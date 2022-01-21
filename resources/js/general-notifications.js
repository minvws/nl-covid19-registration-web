import { getFormData, getXSRFToken } from "./util";

function formChanged(form) {
    const formData = getFormData(form);
    let resolvedIdsInput = formData["resolvedIds"];

    // Get current selected ids
    let resolvedIds = resolvedIdsInput ? JSON.parse(resolvedIdsInput) : [];

    // Loop through every checkbox
    Array.from(form.getElementsByClassName("field_resolved")).forEach(function (
        checkbox
    ) {
        const currentIndex = resolvedIds.indexOf(checkbox.name);
        if (checkbox.checked) {
            // Add new id to selected array
            if (currentIndex === -1) resolvedIds.push(checkbox.name);
        } else {
            // Remove existing array
            if (currentIndex !== -1) resolvedIds.splice(currentIndex);
        }
    });
    // Toggle the resolved button
    form.querySelector("button").disabled = !resolvedIds.length;
    // Save selected ids in the resolvedInput field
    form.querySelector("input.resolvedIds").value = JSON.stringify(resolvedIds);
}

async function submitReadNotification(event) {
    event.preventDefault();
    const form = event.target;
    const formData = getFormData(form);

    await postReadGeneralNotification(form, {
        resolvedIds: formData["resolvedIds"],
    });
}

const postReadGeneralNotification = async (form, formData) => {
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
        body: JSON.stringify(formData),
    });

    console.log(response, response.status);
    if (response.status !== 204) {
        console.error("Request failed");
        // TODO handle server failure
        return;
    }

    if (formData["resolvedIds"] && formData["resolvedIds"].length > 0) {
        Array.from(JSON.parse(formData["resolvedIds"])).forEach(function (id) {
            document.querySelector(
                "#general-notification-" + id
            ).style.display = "none";
        });
    }
};

export const initGeneralNotifications = async () => {
    const generalNotifications = document.querySelectorAll(
        "form.general-notification-form"
    );
    if (!generalNotifications || generalNotifications.length === 0) {
        return;
    }

    // Add change handler for 'read' checkbox
    Array.from(generalNotifications).forEach(function (form) {
        form.addEventListener("submit", submitReadNotification);
        form.addEventListener("change", function () {
            formChanged(form);
        });
    });
};
