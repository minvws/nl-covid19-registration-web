// Fetches the CSRF token from the page.
export function getCsrf(res) {
    const elem = res.html().find('input[name="_token"]');
    const val = elem.attr("value");
    console.log("CSRF Found: ", val);

    return val;
}

// Returns a random number between min and max
export function random(min, max) {
    const num = Math.random() * (max - min) + min;
    return Math.floor(num);
}

// Generates a (non-cryptographic) random string
export function randomString(min, max) {
    const chars =
        "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
    const len = random(min, max);

    var s = "";
    for (var i = 0; i < len; i++) {
        s += chars.charAt(Math.floor(Math.random() * chars.length));
    }

    return s;
}

//
// Add base64 functionality that is not present in the K6 environment when running
//
if (typeof btoa === "undefined") {
    global.btoa = function (str) {
        return new Buffer(str, "binary").toString("base64");
    };
}

if (typeof atob === "undefined") {
    global.atob = function (b64Encoded) {
        return new Buffer(b64Encoded, "base64").toString("binary");
    };
}
