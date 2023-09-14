import { k6_login } from "./login";
import { k6_create_user } from "./create_user";
import { k6_vaccinate } from "./vaccinate";

if (!__ENV.BASE_URI) {
    throw new Error(
        "Base URI is not found. Please set in .env or through -e environment",
    );
}

export function _k6_login() {
    k6_login();
}

export function _k6_create_user() {
    k6_create_user();
}

export function _k6_vaccinate() {
    k6_vaccinate();
}

export let options = {
    scenarios: {
        // Login scenario test different types of login and failed login attempts
        login_scenario: {
            executor: "shared-iterations",

            startTime: "1s",
            gracefulStop: "5s",

            vus: 5,
            iterations: 5,
            maxDuration: "10m",

            exec: "_k6_login",
        },
        // User scenario will create a new user as the admin user.
        create_user_scenario: {
            executor: "shared-iterations",

            startTime: "1s",
            gracefulStop: "5s",

            vus: 5,
            iterations: 5,
            maxDuration: "10m",

            exec: "_k6_create_user",
        },
        vaccinate_scenario: {
            executor: "per-vu-iterations",

            startTime: "1s",
            gracefulStop: "5s",

            vus: 5,
            iterations: 5,
            maxDuration: "10m",

            exec: "_k6_vaccinate",
        },
    },

    // thresholds: { http_req_duration: ['avg<100', 'p(95)<200'] },
    noConnectionReuse: true,
    noCookiesReset: true,
    userAgent: "K6/1.0",
};

export default function () {}
