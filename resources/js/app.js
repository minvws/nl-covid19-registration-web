// TODO: Remove alpinejs once the navigation has been fixed
import "alpinejs";
import { initForms } from "./forms";
import { startTimers } from "./timers";
import { fetchEncryptedNotifications } from "./notifications";

/**
 * Start idle timer and if possible pre-fil fields at page load.
 */
document.addEventListener("DOMContentLoaded", () => {
    startTimers();
    initForms();
    fetchEncryptedNotifications();
});
