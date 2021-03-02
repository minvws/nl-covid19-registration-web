import { logout } from "./logout";
import { fetchNotifications } from "./notifications";

// Timer handles
let pollInterval, logoutTimer, countdownTimer;

/**
 * Show logout warning dialog.
 */
function logoutCountdown() {
    const timeout = document.getElementById("logoutCountdown").value;
    let timeleft = timeout;
    document.getElementById("idleWarning").classList.remove("hidden");
    countdownTimer = setInterval(() => {
        if (timeleft <= 0) {
            clearInterval(countdownTimer);
            logout();
        }
        document.getElementById("progressBar").value = timeout - timeleft;
        timeleft -= 1;
    }, 1000);
}

/**
 * Start idle timer for logout.
 */
function startLogoutTimeout() {
    let timeout = parseInt(document.getElementById("logoutTimeout").value, 10);
    logoutTimer = setTimeout(logoutCountdown, timeout * 1000);
}

/**
 * Poll for notifications.
 */
function pollNotifications() {
    const timeout = document.getElementById("idlePolling").value;
    const notificationWarning = document.getElementById("notificationWarning");
    if (!notificationWarning) return;
    pollInterval = setInterval(async () => {
        try {
            // Fetch route from view
            const route = document.getElementById("notificationsRoute").value;

            // Notifications API returns boolean
            const hasNotifications = await fetchNotifications(route);
            if (!hasNotifications) return;
            notificationWarning.classList.remove("hidden");
        } catch (error) {
            console.error("Failed to fetch notifications:", error);
            clearInterval(pollInterval);
        }
    }, timeout * 1000);
}

/**
 * Start notification timer for polling notifications.
 */
const startNotificationTimer = () => {
    const timeout = parseInt(document.getElementById("idleTimer").value);
    setTimeout(pollNotifications, timeout * 1000);
};

/**
 * Start all application timers
 */
export const startTimers = () => {
    startNotificationTimer();
    startLogoutTimeout();

    let idleWarning = document.querySelector("#idleWarning");
    if (!idleWarning) return;

    // Add event listener to 'cancel logout' from 'idle-warning'
    idleWarning.querySelector("button").addEventListener("click", function () {
        clearInterval(logoutTimer);
        clearInterval(countdownTimer);
        document.getElementById("idleWarning").classList.add("hidden");
        startLogoutTimeout();
    });
};
