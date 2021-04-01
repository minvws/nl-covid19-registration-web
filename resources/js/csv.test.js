import { readFileSync } from "fs";
import { basename, resolve } from "path";
import { parseCsvFile, ParseError, ValidationError } from "./csv";
import { createVaccineNameSelect } from "./__test/helpers/vaccine-name-select-helper";

describe("parseCsvFile", () => {
    createVaccineNameSelect();

    const parseErrorCases = [
        ["./__test/empty.csv"],
        ["./__test/malformed.csv"],
        ["./__test/missing-columns.csv"],
        ["./__test/invalid-columns.csv"],
    ];

    test.each(parseErrorCases)("ParseError: %s", async (filename) => {
        const file = readMockFile(filename);
        await expect(parseCsvFile(file)).rejects.toThrow(ParseError);
    });

    const validationErrorCases = [
        ["./__test/missing-pii.csv"],
        ["./__test/invalid-date.csv"],
        ["./__test/incremental-agb-code.csv"],
        ["./__test/invalid-selection-criterion.csv"],
    ];

    test.each(validationErrorCases)("ValidationError: %s", async (filename) => {
        const file = readMockFile(filename);
        const form = {
            unitTest: true,
            vaccinationBatches: JSON.stringify([
                {
                    hpk_code: 2924528,
                    product_name: "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                    lot_number: "EJ6795",
                    entry_date: "2021-01-04",
                    expiry_date: "2021-04-30",
                },
                {
                    hpk_code: 2924528,
                    product_name: "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                    lot_number: "EJ6796",
                    entry_date: "2021-01-04",
                    expiry_date: "2021-04-30",
                },
            ]),
            vaccineProductNames: JSON.stringify([
                "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                "COVID-19 VACCIN MODERNA INJVLST 0,5ML",
            ]),
        };
        await expect(parseCsvFile(file, form)).rejects.toThrow(ValidationError);
    });

    const validCases = [
        ["./__test/valid.csv"],
        ["./__test/caribbean.csv"],
        ["./__test/caribbean-sedula.csv"],
    ];
    test.each(validCases)("valid: %s", async (filename) => {
        const file = readMockFile(filename);
        const form = {
            unitTest: true,
            vaccineProductNames: JSON.stringify([
                "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                "COVID-19 VACCIN MODERNA INJVLST 0,5ML",
            ]),
            vaccinationBatches: JSON.stringify([
                {
                    hpk_code: 2924528,
                    product_name: "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                    lot_number: "EJ6796",
                    entry_date: "2021-01-04",
                    expiration_date: "2021-04-30",
                },
                {
                    hpk_code: 2924528,
                    product_name: "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                    lot_number: "EM0477",
                    entry_date: "2021-01-11",
                    expiration_date: "2021-04-30",
                },
                {
                    hpk_code: 2924528,
                    product_name: "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                    lot_number: "EJ6134",
                    entry_date: "2021-01-04",
                    expiration_date: "2021-04-30",
                },
                {
                    hpk_code: 2924536,
                    product_name: "COVID-19 VACCIN MODERNA INJVLST 0,5ML",
                    lot_number: 300042698,
                    entry_date: "2021-01-18",
                    expiration_date: "2021-06-18",
                },
                {
                    hpk_code: 2924528,
                    product_name: "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                    lot_number: "EJ6788",
                    entry_date: "2021-01-18",
                    expiration_date: "2021-04-30",
                },
                {
                    hpk_code: 2924528,
                    product_name: "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                    lot_number: "EJ6795",
                    entry_date: "2021-01-04",
                    expiration_date: "2021-04-30",
                },
                {
                    hpk_code: 2924528,
                    product_name: "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                    lot_number: "EJ6789",
                    entry_date: "2021-01-18",
                    expiration_date: "2021-04-30",
                },
            ]),
        };
        await expect(parseCsvFile(file, form)).resolves.toEqual(
            expect.any(Array)
        );
    });
});

function readMockFile(filename) {
    const data = readFileSync(resolve(__dirname, filename), "utf-8");
    return new File([data], basename(filename), { type: "text/csv" });
}
