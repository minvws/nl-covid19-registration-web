import { authenticator } from "otplib";
import "./commands";
import addContext from "mochawesome/addContext";

Cypress.randomPrefix = (length = 7) => {
    return Math.random().toString(36).substring(length);
};

Cypress.totp = (code) => {
    return authenticator.generate(code);
};

Cypress.on("test:after:run", (test, runnable) => {
    if (test.state === "failed") {
        const screenshotFileName = `${runnable.parent.title} -- ${test.title} (failed).png`;
        addContext(
            { test },
            {
                title: "Screenshot",
                value: `screenshots/${Cypress.spec.name}/${screenshotFileName}`,
            }
        );
    }

    addContext(
        { test },
        { title: "Video", value: `videos/${Cypress.spec.name}.mp4` }
    );
});
