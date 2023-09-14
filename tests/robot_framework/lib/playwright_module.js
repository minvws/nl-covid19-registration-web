// phpcs:ignoreFile
/*eslint-env node*/

async function log_all_browser_requests(page) {
    page.on("request", (request) =>
        console.log(">>", request.method(), request.url()),
    );
    page.on("response", (response) =>
        console.log("<<", response.status(), response.url()),
    );
    page.on("console", (message) =>
        console.log("-- CONSOLE -- ", message.text()),
    );
}

exports.__esModule = true; /*eslint-env node*/
exports.log_all_browser_requests = log_all_browser_requests;
