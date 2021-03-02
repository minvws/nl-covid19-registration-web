import otplib from "otplib";
import "./commands";

Cypress.randomPrefix = (length = 7) => {
    return Math.random().toString(36).substring(length);
};

Cypress.totp = (code) => {
    return otplib.authenticator.generate(code);
};
