import "../../public/js/form-help";
import "../../public/js/navigation";

import { initForms } from "./forms";
import { startTimers } from "./timers";
import { fetchEncryptedNotifications } from "./notifications";
import { fetchEncryptedInspectionRequests } from "./inspection-requests";
import { fetchEncryptedAuditRequests } from "./audit-trails";

/**
 * Start idle timer and if possible pre-fil fields at page load.
 */
document.addEventListener("DOMContentLoaded", () => {
    startTimers();
    initForms();
    fetchEncryptedNotifications();
    fetchEncryptedInspectionRequests();
    fetchEncryptedAuditRequests();
});
