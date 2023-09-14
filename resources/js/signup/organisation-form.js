import { addDynamicRow } from "../forms-util";

export const initOrganisationForm = (form) => {
    // Check if this is the correct form
    const addContactButton = form.querySelector("#add-contact");
    const contacts = form.querySelector("#contacts");
    if (!addContactButton) return;

    // Create the data for every new dynamically added row
    const rowData = [
        {
            data: "contact",
            class: ".contact_name",
            property: "name",
        },
        {
            data: "contact",
            class: ".contact_function",
            property: "function",
        },
    ];
    // Add event listener for add Physician button
    addContactButton.addEventListener("click", function (event) {
        addDynamicRow(event, contacts, rowData, ".remove", ".contact");
    });

    // Add existing rows (From previous input)
    const currentContacts = form["contact"];
    if (!currentContacts) return;

    // Parse input from the previously entered values
    const oldContacts = JSON.parse(currentContacts.value);
    if (!oldContacts.length) {
        // Add the first row for the organisation
        addDynamicRow(
            { target: addContactButton },
            contacts,
            rowData,
            ".remove",
            ".contact",
        );
        return;
    }

    // Add previously added rows
    oldContacts.forEach((element) => {
        const oldRowData = rowData;

        // Set the content
        rowData[0]["value"] = element["name"];
        rowData[1]["value"] = element["function"];

        // Add the row
        addDynamicRow(
            { target: addContactButton },
            contacts,
            oldRowData,
            ".remove",
            ".contact",
        );
    });
};
