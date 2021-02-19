import { readFileSync } from "fs";
import { basename, resolve } from "path";
import { parseCsvFile, ParseError, ValidationError } from "./csv";
import {
    productFoo,
    productBar,
    lotNumberFoo,
    lotNumberBar,
    createVaccineNameSelect,
} from "./__test/helpers/vaccine-name-select-helper";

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
        ["./__test/invalid-caribean.csv"],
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

    const validCases = [["./__test/valid.csv"], ["./__test/caribbean.csv"]];
    test.each(validCases)("valid: %s", async (filename) => {
        const file = readMockFile(filename);
        const form = {
            unitTest: true,
            vaccineProductNames: JSON.stringify([
                "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
            ]),
            vaccinationBatches: JSON.stringify([
                {
                    product_name: productFoo,
                    lot_number: lotNumberFoo,
                },
                {
                    product_name: productBar,
                    lot_number: lotNumberBar,
                },
                {
                    product_name: "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                    lot_number: "EJ6795",
                    entry_date: "2021-01-04",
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
