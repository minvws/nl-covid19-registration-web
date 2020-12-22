require('./bootstrap');
require('alpinejs');
require('@kingshott/iodine');
const { SodiumPlus } = require('sodium-plus');
const { X25519PublicKey } = require('sodium-plus');
let sodium;
let valid = false;

// Add bsn validation
Iodine.addRule('bsn', (value) => {
    let char_count = value.length;
    let sum = 0;
    for (let i=1; i<10; i++) {
        let amount = value.charAt(i-1);
        if (i === 9 ) {
            sum -= amount*(10-i);
        } else {
            sum += amount*(10-i);
        }
    }
    return sum % 11 === 0 && char_count === 9;
});

// Validation messages
Iodine.setErrorMessages({
    bsn : 'Geen valide BSN',
    required: 'Verplicht veld',
    numeric: 'Niet numerische waarde ingevoerd',
    minimum: `Minimaal [PARAM] tekens verwacht`,
    maximum: `Maximaal [PARAM] tekens verwacht`,
});

// Form validation rules
const rules = {
    bsn : ['required', 'numeric', 'bsn'],
    serial : ['required'],  // TODO validation?!
    location : ['required', 'string', 'minimum:1', 'maximum:128'],
};

// Form fields to be encrypted
const encrypt = [
    'bsn', 'serial', 'location', 'note'
];

// Fields to remember and pre-fill
const remember = [
    'location'
];

// Fields that should be empty before showing notification
const shouldBeEmptyForNotification = [
    'bsn', 'serial', 'note'
];

/**
 * Validate the registration form, encrypt the values and submit it.
 **/
window.register = (async (event) => {
    'use strict';
    // Prevent the standard submission of the form
    event.preventDefault();
    // Reset the flag
    valid = true;
    // Stop auto-disappearing messages
    if (window.clearValidation) {
        clearInterval(window.clearValidation);
    }
    // Iterate through the form fields to validate
    for (const field in rules) {
        // Locate the field's input and validation span
        let input   = document.getElementById(field);
        let message = input.nextElementSibling;
        // Hide all existing messages
        message.classList.add('hidden');
        // Validate the field's value
        let result = Iodine.is(input.value, rules[field]);
        // Handle any failed validation
        if (result !== true) {
            // Toggle the flag
            valid = false;
            // Update the form
            message.classList.remove('hidden');
            message.innerHTML = Iodine.getErrorMessage(result);
        }
    }
    // Check whether or not to submit the form
    if (!valid) {
        // Automatically hide warnings after 3 seconds
        window.clearValidation = setTimeout(() => {
            for (const field in rules) {
                let message = document.getElementById(field).nextElementSibling;
                message.classList.add('hidden');
            }
        }, 3000);
        return;
    }
    // Iterate through fields to remember
    for (const field of remember) {
        let input = document.getElementById(field);
        // Update local storage
        localStorage.setItem(field, input.value);
    }
    if (!sodium) {
        sodium = await SodiumPlus.auto();
    }
    // Get the pubkey from the form
    let buf = new Buffer(document.getElementById('pubkey').value, 'base64');
    let pubkey = new X25519PublicKey(buf);
    // Iterate through the form fields to encrypt
    for (const field of encrypt) {
        // Locate the field's input
        let input = document.getElementById(field);
        // Hide the field
        input.setAttribute('type', 'hidden');
        input.setAttribute('class', 'hidden');
        // Encrypt data
        let value = await sodium.crypto_box_seal(input.value, pubkey);
        // Replace form field value with encrypted data
        input.value = value.toString('base64');
    }
    let form = document.getElementById('banaan');
    form.setAttribute('class', 'hidden');
    form.submit();
});

/**
 * Show logout warning dialog.
 */
window.logoutCountdown = (() => {
    'use strict';
    const timeout = document.getElementById('logoutCountdown').value;
    let timeleft = timeout;
    document.getElementById('idleWarning').setAttribute('class', 'block');
    let downloadTimer = setInterval(() => {
        if(timeleft <= 0){
            clearInterval(downloadTimer);
            document.getElementById('logoutForm').submit();
        }
        document.getElementById('progressBar').value = timeout - timeleft;
        timeleft -= 1;
    }, 1000);
});

/**
 * Reset logout timer.
 */
window.resetLogoutTimeout = (() => {
    'use strict';
    clearInterval(window.logoutTimer);
    window.initLogoutTimeout();
    document.getElementById('idleWarning').setAttribute('class', 'hidden');
});

/**
 * Start idle timer for logout.
 */
window.initLogoutTimeout = (() => {
    'use strict';
    let timeout = document.getElementById('logoutTimeout').value;
    window.logoutTimer = setTimeout(() => {
        window.logoutCountdown();
    }, timeout * 1000);
});

/**
 * Reset polling timer.
 */
window.resetNotificationPolling = (() => {
    'use strict';
    clearInterval(window.idleTimer);
    clearInterval(window.pollTimer);
    window.initIdleTimer();
});

/**
 * Poll for notifications.
 */
window.pollNotifications = (() => {
    'use strict';
    const timeout = document.getElementById('idlePolling').value;
    window.pollTimer = setInterval(() => {
        axios.get('/notifications')
            .then(function (response) {
                // Notifications API returns boolean
                if (response.data) {
                    for (const field of shouldBeEmptyForNotification) {
                        // Reset polling when field not empty
                        if (document.getElementById(field).value !== '') {
                            return window.resetNotificationPolling();
                        }
                    }
                    document.getElementById('notificationWarning').classList.remove('hidden');
                }
            });
    }, timeout * 1000);
});

/**
 * Start idle timer for polling notifications.
 */
window.initIdleTimer = (() => {
    'use strict';
    const timeout = document.getElementById('idleTimer').value;
    window.idleTimer = setTimeout(() => {
        window.pollNotifications();
    }, timeout * 1000);
});

/**
 * Start idle timer and if possible pre-fil fields at page load.
 */
document.addEventListener('DOMContentLoaded', () => {
    'use strict';
    window.initLogoutTimeout();
    window.initIdleTimer();
    // Iterate through fields
    for (const field of remember) {
        // Get data from localStorage
        let data = localStorage.getItem(field);
        if (data) {
            // Get fields
            let input = document.getElementById(field);
            if (input) {
                // Update field with data
                input.value = data;
            }
        }
    }
});
