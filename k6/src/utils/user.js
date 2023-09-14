import totp from "totp-generator";
import http from "k6/http";
import { check } from "k6";
import { random, getCsrf } from "./utils";

// Changes the password for the user from old to new.
export function changePassword(csrf, username, oldPass, newPass) {
    var params = {
        headers: {
            "Content-Type": "application/json",
        },
    };

    var payload = JSON.stringify({
        _token: csrf,
        current_password: oldPass,
        password: newPass,
        password_confirmation: newPass,
    });

    const res = http.post(
        `${__ENV.BASE_URI}/users.change-password`,
        payload,
        params,
    );

    check(res, { "is status 200": (r) => r.status === 200 });
    check(res, {
        "finding registration page": (r) =>
            r.body.includes("Registreer vaccinatie"),
    });
}

// Creates a user with the given email and name.
export function createUser(email, name, csrf) {
    var params = {
        headers: {
            "Content-Type": "application/json",
        },
    };

    // Create the users
    var payload = JSON.stringify({
        name,
        email,
        _token: csrf,
    });

    var res = http.post(`${__ENV.BASE_URI}/users`, payload, params);
    check(res, { "is status 200": (r) => r.status === 200 });
    check(res, {
        "scan 2fa page": (r) =>
            r.body.includes("Laat de gebruiker a.u.b. deze QR-code scannen"),
    });

    // Extract 2FA token and password
    const tfatoken = res
        .html()
        .find("*[data-2fa-token]")
        .attr("data-2fa-token");

    var re = /window.print\(\)'>(\S+)<\/body>/;
    const matches = res.body.match(re);
    const passwd = matches[1];

    // validate 2fa token so the user is onboarded
    payload = JSON.stringify({
        _method: "put",
        code: totp(tfatoken),
        _token: getCsrf(res),
    });
    const url = res.html().find("*[data-k6='update-form']").attr("action");
    res = http.post(url, payload, params);
    check(res, { "is status 200": (r) => r.status === 200 });

    return {
        token: tfatoken,
        password: passwd,
    };
}

// Let the user login with the given credentials
export function login(email, password, twofatoken) {
    var params = {
        headers: {
            "Content-Type": "application/json",
        },
    };

    // Goto login page
    let res = http.get(`${__ENV.BASE_URI}/login`);
    check(res, { "is status 200": (r) => r.status === 200 });

    // Fail attempt: Cant login without CSRF token
    payload = JSON.stringify({
        email,
        password,
    });

    res = http.post(`${__ENV.BASE_URI}/login`, payload, params);
    check(res, { "is status 419": (r) => r.status === 419 });
    check(res, { "expired page": (r) => r.body.includes("Expired") });

    // Fail attempt: Login with incorrect account
    res = http.get(`${__ENV.BASE_URI}/login`);
    check(res, { "is status 200": (r) => r.status === 200 });

    payload = JSON.stringify({
        email,
        password: "thisisanincorrectpassword",
        _token: getCsrf(res),
    });

    res = http.post(`${__ENV.BASE_URI}/login`, payload, params);
    check(res, { "is status 200": (r) => r.status === 200 });
    check(res, {
        "incorrect credentials page": (r) =>
            r.body.includes(
                "Deze combinatie van e-mailadres en wachtwoord is niet geldig",
            ),
    });

    //
    // Successful attempt: Login with correct credentials
    payload = JSON.stringify({
        email,
        password,
        _token: getCsrf(res),
    });

    res = http.post(`${__ENV.BASE_URI}/login`, payload, params);
    check(res, { "is status 200": (r) => r.status === 200 });
    check(res, {
        "1 asking for 2fa": (r) =>
            r.body.includes(
                "Bevestig toegang tot uw account door de authenticatiecode in te voeren",
            ),
    });

    //
    // Failed attempt: Login with incorrect TOTP
    params = {
        headers: {
            "Content-Type": "application/json",
        },
    };
    payload = JSON.stringify({
        code: "123456",
        _token: getCsrf(res),
    });
    res = http.post(`${__ENV.BASE_URI}/two-factor-challenge`, payload, params);

    check(res, { "is status 200": (r) => r.status === 200 });
    check(res, {
        "2FA invalid": (r) =>
            r.body.includes(
                "De opgegeven tweefactorauthenticatiecode was ongeldig.",
            ),
    });

    // Successfull attempt: Retry again with correct otp
    var payload = JSON.stringify({
        email,
        password,
        _token: getCsrf(res),
    });

    res = http.post(`${__ENV.BASE_URI}/login`, payload, params);
    check(res, { "is status 200": (r) => r.status === 200 });
    check(res, {
        "2 asking for 2fa": (r) =>
            r.body.includes(
                "Bevestig toegang tot uw account door de authenticatiecode in te voeren",
            ),
    });

    // Correct 2FA login
    payload = JSON.stringify({
        code: twofatoken,
        _token: getCsrf(res),
    });
    return http.post(`${__ENV.BASE_URI}/two-factor-challenge`, payload, params);
}

// Do a quick login by logging in directly with the correct credentials
export function quickLogin(email, password, twofatoken) {
    var params = {
        headers: {
            "Content-Type": "application/json",
        },
    };

    // Goto login page
    let res = http.get(`${__ENV.BASE_URI}/login`);
    check(res, { "is status 200": (r) => r.status === 200 });

    // post OTP
    var payload = JSON.stringify({
        email,
        password,
        _token: getCsrf(res),
    });

    res = http.post(`${__ENV.BASE_URI}/login`, payload, params);
    check(res, { "is status 200": (r) => r.status === 200 });
    check(res, {
        "3 asking for 2fa": (r) =>
            r.body.includes(
                "Bevestig toegang tot uw account door de authenticatiecode in te voeren",
            ),
    });

    // Correct 2FA login
    payload = JSON.stringify({
        code: twofatoken,
        _token: getCsrf(res),
    });

    return http.post(`${__ENV.BASE_URI}/two-factor-challenge`, payload, params);
}

// Log the user out
export function logout(csrfToken) {
    var params = {
        headers: {
            "Content-Type": "application/json",
        },
    };

    const payload = JSON.stringify({
        _token: csrfToken,
    });

    const res = http.post(`${__ENV.BASE_URI}/logout`, payload, params);
    check(res, { "is status 200": (r) => r.status === 200 });
}

// Create a regular (vaccinator) user
export function createRegularUser() {
    // Login as admin
    var res = quickLogin(
        __ENV.ADMIN_EMAIL,
        __ENV.ADMIN_PASSWORD,
        totp(__ENV.ADMIN_TOTP_SECRET),
    );
    check(res, { "is status 200": (r) => r.status === 200 });
    check(res, {
        "Register page found": (r) => r.body.includes("Registreer gebruiker"),
    });

    // Create random user
    const rnd = random(10000000, 99999999);
    const username = "user_" + rnd + "@noxdev.nl";
    const password = "secret" + rnd;
    const tokenpass = createUser(username, "user " + rnd, getCsrf(res));

    // Logout admin and login with new credentials
    logout(getCsrf(res));
    res = quickLogin(username, tokenpass.password, totp(tokenpass.token));

    // change password to our own password
    changePassword(getCsrf(res), username, tokenpass.password, password);

    return {
        user: username,
        password: password,
        token: tokenpass.token,
    };
}
