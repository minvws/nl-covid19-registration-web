import { check, group } from "k6";
import totp from "totp-generator";
import { login } from "./utils/user";

if (!__ENV.BASE_URI) {
    throw new Error(
        "Base URI is not found. Please set in .env or through -e environment",
    );
}

export function k6_login() {
    group("login", function () {
        group("incorrect login", function () {
            const res = login(
                __ENV.ADMIN_EMAIL,
                __ENV.ADMIN_PASSWORD,
                "123456",
            );

            check(res, { "is status 200": (r) => r.status === 200 });
        });

        group("correct admin login", function () {
            const res = login(
                __ENV.ADMIN_EMAIL,
                __ENV.ADMIN_PASSWORD,
                totp(__ENV.ADMIN_TOTP_SECRET),
            );
            check(res, { "is status 200": (r) => r.status === 200 });
            check(res, {
                "Register page found": (r) =>
                    r.body.includes("Registreer gebruiker"),
            });
        });
    });
}
