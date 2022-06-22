import "../../public/js/filters";
import "../../public/js/form-help";
import "../../public/js/navigation";

import { initForms } from "./forms";
import { startTimers } from "./timers";
import { fetchEncryptedNotifications } from "./notifications";
import { fetchEncryptedInspectionRequests } from "./inspection-requests";
import { fetchEncryptedAuditRequests } from "./audit-trails";
import { logout } from "./logout";

/**
 * Start idle timer and if possible pre-fil fields at page load.
 */
document.addEventListener("DOMContentLoaded", () => {
    startTimers();
    initForms();
    fetchEncryptedNotifications();
    fetchEncryptedInspectionRequests();
    fetchEncryptedAuditRequests();

    // Add logout handler
    const logoutLink = document.querySelector("#logout");
    if (logoutLink) {
        logoutLink.addEventListener("click", logout);
    }

    // Add submit handler to show-totp-link if found on page
    const el = document.getElementById("show-totp-token");
    el &&
        el.addEventListener("click", (evt) => {
            evt.preventDefault();
            document.getElementById("totp-token").style.display = "block";
        });
});
