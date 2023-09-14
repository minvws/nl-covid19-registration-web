import { addDynamicRow, setFieldRequired } from "../forms-util";

const otpClasses = { 0: "no-otp", 1: "has-otp" };

/**
 * Switches between 'default', 'has-otp' and 'no-otp' form states
 * @param {HTMLFormElement} form
 **/
function updateHasOtp(form) {
    const otpClass = otpClasses[form.has_otp.value] || "default";
    form.classList.remove("default", "no-otp", "has-otp");
    form.classList.add(otpClass);

    // Set the fields' required state
    const hasOtp = otpClass === "has-otp";
    const noOtp = otpClass === "no-otp";

    const organisationFieldset = form.querySelector(".visible-when-has-otp");
    const practiceFieldset = form.querySelector(".visible-when-no-otp");
    if (hasOtp) {
        organisationFieldset.classList.remove("hidden");
        practiceFieldset.classList.add("hidden");
    }
    if (noOtp) {
        organisationFieldset.classList.add("hidden");
        practiceFieldset.classList.remove("hidden");
    }
    organisationFieldset.querySelectorAll("input").forEach((input) => {
        setFieldRequired(input, hasOtp);
    });
    practiceFieldset.querySelectorAll("input").forEach((input) => {
        setFieldRequired(input, noOtp);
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

    // Add event listener for the add extra organisation button
    addOrganisationButton.addEventListener("click", function (event) {
        addDynamicRow(
            event,
            organisations,
            getOrganisationRowFields(),
            ".remove",
            ".organisation",
        );
        updateHasOtp(form);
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
            getOrganisationRowFields(),
            ".remove",
            ".organisation",
        );
    } else {
        oldOrganisations.forEach((element) => {
            addDynamicRow(
                { target: addOrganisationButton },
                organisations,
                getOrganisationRowFields(element["name"], element["code"]),
                ".remove",
                ".organisation",
            );
        });
    }
    updateHasOtp(form);
};

function getOrganisationRowFields(name = "", code = "") {
    const nameField = {
        data: "organisation",
        class: ".organisation_name",
        property: "name",
        value: name,
    };

    const codeField = {
        data: "organisation",
        class: ".organisation_code",
        property: "code",
        value: code,
    };

    return [nameField, codeField];
}
