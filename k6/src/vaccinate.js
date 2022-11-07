import { check, group } from "k6";
import http from "k6/http";
import { createRegularUser } from "./utils/user";
import { getCsrf, randomString } from "./utils/utils.js";

if (!__ENV.BASE_URI) {
    throw new Error(
        "Base URI is not found. Please set in .env or through -e environment"
    );
}

// Cached credentials of the logged-in user on this __VU
var credentials = null;

export function k6_vaccinate() {
    group("vaccinate", function () {
        if (credentials == null) {
            credentials = createRegularUser();
        }

        console.log(`${__VU} USER: ${credentials.user}`);

        const params = {
            headers: {
                "Content-Type": "application/json",
            },
        };

        // Goto create page
        var res = http.get(`${__ENV.BASE_URI}/vaccinations/create`);
        check(res, { "is status 200": (r) => r.status === 200 });

        // Post random base64 data, we do not test for correctness of the data
        const payload = JSON.stringify({
            _token: getCsrf(res),
            pubkey: "C8mEFN9N/DGDSr20mAXULQ2/80+j2BKdawULQLWBQSw=", // dummy key
            js_detected: "1",
            source: btoa("web"),
            row_number: btoa("1"),
            filename: btoa("test.csv"),
            type: btoa("bsn"),
            bsn: btoa(randomString(60, 80)),
            zorgnummer: btoa(randomString(60, 80)),
            date_of_birth: btoa(randomString(60, 80)),
            surname: btoa(randomString(60, 80)),
            date_of_vaccination: btoa(randomString(60, 80)),
            vaccine_name: btoa(randomString(60, 80)),
            lot_number: btoa(randomString(60, 80)),
            vaccination_number: btoa(randomString(60, 80)),
            location: btoa(randomString(60, 80)),
            agb_code: btoa(randomString(60, 80)),
            applicator: btoa(randomString(60, 80)),
            applicator_function: btoa(randomString(60, 80)),
            selection_criterion: btoa(randomString(60, 80)),
            note: btoa(randomString(60, 80)),
        });

        res = http.post(`${__ENV.BASE_URI}/vaccinations`, payload, params);
        check(res, { "is status 200": (r) => r.status === 200 });
        check(res, {
            "finding registered vaccination": (r) =>
                r.body.includes(
                    "Vaccinatie verzonden. Let op: er vindt nu gegevenscontrole plaats. U ontvangt een melding als een registratie niet verwerkt kan worden."
                ),
        });
    });
}
