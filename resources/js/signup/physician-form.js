import { addDynamicRow } from "../forms-util";

const otpClasses = { 0: "no-otp", 1: "has-otp" };

/**
 * Switches between 'default', 'has-otp' and 'no-otp' form states
 * @param {HTMLFormElement} form
 * @param {boolean} hasOtp
 **/
function updateHasOtp(form) {
    const otpClass = otpClasses[form.has_otp.value] || "default";
    form.classList.remove("default", "no-otp", "has-otp");
    form.classList.add(otpClass);

    // Set the fields' required state
    const hasOtp = otpClass == "has-otp";
    const noOtp = otpClass == "no-otp";
    form.querySelectorAll(".visible-when-has-otp input").forEach((input) => {
        input.required = hasOtp;
    });
    form.querySelectorAll(".visible-when-no-otp input").forEach((input) => {
        input.required = noOtp;
    });

    // Enable the submit button
    form.querySelector("#submit").disabled = false;
}

export const initPhysicianForm = (form) => {
    const addOrganisationButton = form.querySelector("#add-organisation");
    const organisations = form.querySelector("#organisations");
    form.querySelectorAll('[name="has_otp"]').forEach((radioInput) => {
        radioInput.addEventListener("change", () => {
            updateHasOtp(form);
        });
    });

    // Add event listeners for adding extra organisations
    if (!organisations) return;
    // Create the data for every new dynamically added row
    const rowData = [
        {
            data: "organisation",
            class: ".organisation_name",
            property: "name",
        },
        {
            data: "organisation",
            class: ".organisation_code",
            property: "code",
        },
    ];

    // Add event listener for the add extra organisation button
    addOrganisationButton.addEventListener("click", function (event) {
        addDynamicRow(
            event,
            organisations,
            rowData,
            ".remove",
            ".organisation"
        );
    });

    // Add existing rows (From previous input)
    const currentOrganisations = form["organisation"];
    if (!currentOrganisations) return;

    // Parse input from the previously entered values
    const oldOrganisations = JSON.parse(currentOrganisations.value);
    if (!oldOrganisations.length) {
        addDynamicRow(
            { target: addOrganisationButton },
            organisations,
            rowData,
            ".remove",
            ".organisation"
        );
    } else {
        oldOrganisations.forEach((element) => {
            const oldRowData = rowData;
            rowData[0]["value"] = element["name"];
            rowData[1]["value"] = element["code"];
            addDynamicRow(
                { target: addOrganisationButton },
                organisations,
                oldRowData,
                ".remove",
                ".organisation"
            );
        });
    }
    updateHasOtp(form);
};
