import { readFileSync } from "fs";
import { basename, resolve } from "path";
import { parseCsvFile, ParseError, ValidationError } from "./csv";
import { createVaccineNameSelect } from "./__test/helpers/vaccine-name-select-helper";
import { createVaccineNumberElement } from "./__test/helpers/vaccine-number-helper";

beforeAll(() => {
    createVaccineNameSelect();
    createVaccineNumberElement();
});

describe("Parse Vaccination CSV", () => {
    const form = {
        form: { id: "import-vaccination" },
        unitTest: true,
        vaccineProductNames: JSON.stringify({
            "COVID-19 VACCIN PFIZER INJVLST 0,3ML":
                "COVID-19 VACCIN PFIZER INJVLST 0,3ML (2924528)",
            "COVID-19 VACCIN MODERNA INJVLST 0,5ML":
                "COVID-19 VACCIN MODERNA INJVLST 0,5ML (2924536)",
        }),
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

    test("ParseError: empty.csv", async () => {
        expect.assertions(2);
        try {
            const file = readMockFile("./__test/empty.csv");
            await parseCsvFile(file, form);
        } catch (error) {
            expect(error).toBeInstanceOf(ParseError);
            expect(error.errors).toEqual([
                {
                    row: 1,
                    key: "",
                    error: "Kolomkoppen ontbreken of zijn onjuist gescheiden",
                },
            ]);
        }
    });

    test("ParseError: invalid-columns.csv", async () => {
        expect.assertions(2);
        try {
            const file = readMockFile("./__test/invalid-columns.csv");
            await parseCsvFile(file, form);
        } catch (error) {
            expect(error).toBeInstanceOf(ParseError);
            expect(error.errors).toEqual([
                {
                    row: 1,
                    key: "",
                    error: "Kolomkoppen ontbreken of zijn onjuist gescheiden",
                },
            ]);
        }
    });

    test("ParseError: missing-columns.csv", async () => {
        expect.assertions(2);
        try {
            const file = readMockFile("./__test/missing-columns.csv");
            await parseCsvFile(file, form);
        } catch (error) {
            expect(error).toBeInstanceOf(ParseError);
            expect(error.errors).toEqual([
                {
                    row: 1,
                    key: "lot_number",
                    error: "Ontbrekende kolom",
                },
            ]);
        }
    });

    test("ParseError: extra-columns.csv", async () => {
        expect.assertions(2);
        try {
            const file = readMockFile("./__test/extra-columns.csv");
            await parseCsvFile(file, form);
        } catch (error) {
            expect(error).toBeInstanceOf(ParseError);
            expect(error.errors).toEqual([
                {
                    row: 1,
                    key: "extracolumn",
                    error: "Onbekende of ongeldige kolom",
                },
            ]);
        }
    });

    test("ParseError: too-many-fields.csv", async () => {
        expect.assertions(2);
        try {
            const file = readMockFile("./__test/too-many-fields.csv");
            await parseCsvFile(file, form);
        } catch (error) {
            expect(error).toBeInstanceOf(ParseError);
            expect(error.errors).toEqual([
                {
                    row: 2,
                    key: "",
                    error: "Aantal kolommen komt niet overeen met kolomkoppen",
                },
            ]);
        }
    });

    test("ParseError: too-few-fields.csv", async () => {
        expect.assertions(2);
        try {
            const file = readMockFile("./__test/too-few-fields.csv");
            await parseCsvFile(file, form);
        } catch (error) {
            expect(error).toBeInstanceOf(ParseError);
            expect(error.errors).toEqual([
                {
                    row: 2,
                    key: "",
                    error: "Aantal kolommen komt niet overeen met kolomkoppen",
                },
            ]);
        }
    });

    test("ParseError: invalid-alias-headers.csv", async () => {
        expect.assertions(2);
        try {
            const file = readMockFile("./__test/invalid-alias-headers.csv");
            await parseCsvFile(file, form);
        } catch (error) {
            expect(error).toBeInstanceOf(ParseError);
            expect(error.errors).toEqual([
                {
                    row: 1,
                    key: "onbekende_header",
                    error: "Onbekende of ongeldige kolom",
                },
            ]);
        }
    });

    test("ParseError: similarity-columns.csv", async () => {
        expect.assertions(2);
        try {
            const file = readMockFile("./__test/similarity-columns.csv");
            await parseCsvFile(file, form);
        } catch (error) {
            expect(error).toBeInstanceOf(ParseError);
            expect(error.errors).toEqual([
                {
                    row: 1,
                    key: "surname",
                    error: "Ontbrekende kolom",
                },
                {
                    row: 1,
                    key: "date_of_vaccination",
                    error: "Ontbrekende kolom",
                },
                {
                    row: 1,
                    key: "zurname",
                    error: "Onbekende of ongeldige kolom- bedoelde je 'surname'?",
                },
                {
                    row: 1,
                    key: "date_of_vacinnation",
                    error: "Onbekende of ongeldige kolom- bedoelde je 'date_of_vaccination'?",
                },
            ]);
        }
    });

    const validationErrorCases = [
        ["./__test/missing-pii.csv"],
        ["./__test/invalid-date.csv"],
        ["./__test/incremental-agb-code.csv"],
        ["./__test/invalid-selection-criterion.csv"],
        ["./__test/caribbean-sedula.csv"],
    ];

    test.each(validationErrorCases)("ValidationError: %s", async (filename) => {
        const file = readMockFile(filename);
        await expect(parseCsvFile(file, form)).rejects.toThrow(ValidationError);
    });

    const validCases = [
        ["./__test/valid.csv"],
        ["./__test/alias-headers.csv"],
        ["./__test/booster.csv"],
        ["./__test/caribbean.csv"],
    ];
    test.each(validCases)("valid: %s", async (filename) => {
        const file = readMockFile(filename);
        await expect(parseCsvFile(file, form)).resolves.toEqual(
            expect.any(Array),
        );
    });
});

describe("Parse Dossier CSV", () => {
    const form = {
        form: { id: "import-dossier-csv" },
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
                lot_number: 300042698, // in reality this is a string, but "just in case"...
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

    const validCases = [["./__test/dossier/csv/valid.csv"]];
    test.each(validCases)("valid: %s", async (filename) => {
        const file = readMockFile(filename);
        await expect(parseCsvFile(file, form)).resolves.toEqual(
            expect.any(Array),
        );
    });
});

function readMockFile(filename) {
    const data = readFileSync(resolve(__dirname, filename), "utf-8");
    return new File([data], basename(filename), { type: "text/csv" });
}
