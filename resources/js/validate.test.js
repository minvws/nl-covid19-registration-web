import {
    isRequiredField,
    validateOne,
    validateMulti,
    validateRecord,
} from "./validate";
import {
    productFoo,
    productBar,
    lotNumberFoo,
    lotNumberBar,
    createVaccineNameSelect,
} from "./__test/helpers/vaccine-name-select-helper";
import __ from "./translate";

describe("validateOne", () => {
    const cases = [
        ["111222333", ["bsn"], false],
        ["123456782", ["bsn"], false],
        ["12345672", ["bsn"], false],
        ["123456789", ["bsn"], "Voer een geldig BSN in"],
        ["1234567", ["bsn"], "Voer een geldig BSN in"],
        ["anything", ["required"], false],
        ["", ["required"], "Dit is een verplicht veld"],
        ["1234", ["numeric"], false],
        ["kaas", ["numeric"], "Voer een numerieke waarde in"],
        ["a", ["minimum:1"], false],
        ["a", ["minimum:2"], "Voer minimaal 2 tekens in"],
        ["kaas", ["maximum:4"], false],
        ["kaaskoekjes", ["maximum:4"], "Voer maximaal 4 tekens in"],
        ["ja", ["maximum:1"], "Voer maximaal 1 tekens in"], // meh
        ["kaas", ["in:kaas,koekjes"], false],
        // ["4", ["in:1,2,3"], "Kies één van de voorgeschreven waarden"],
        // graceful support for other delimiters and missing 0-pad on MM or DD are covered via ./normalize.js
        ["1970-01-01", ["date_string"], false],
        [
            "70-01-01",
            ["date_string"],
            "Voer een geldige datum in, in de vorm JJJJ-MM-DD of DD-MM-JJJJ",
        ],
        [
            "1970-1-1",
            ["date_string"],
            "Voer een geldige datum in, in de vorm JJJJ-MM-DD of DD-MM-JJJJ",
        ],
        [
            "1970-13-01",
            ["date_string"],
            "Voer een geldige datum in, in de vorm JJJJ-MM-DD of DD-MM-JJJJ",
        ],
        [
            "1970-02-31",
            ["date_string"],
            "Voer een geldige datum in, in de vorm JJJJ-MM-DD of DD-MM-JJJJ",
        ],
        [
            "1970-1-1",
            ["date_string"],
            "Voer een geldige datum in, in de vorm JJJJ-MM-DD of DD-MM-JJJJ",
        ],
        [
            "1970-01",
            ["date_string"],
            "Voer een geldige datum in, in de vorm JJJJ-MM-DD of DD-MM-JJJJ",
        ],
        ["1900", ["date_of_birth"], false],
        ["2021", ["date_of_birth"], false],
        [
            "1899",
            ["date_of_birth"],
            "Voer een geldig geboortejaar in, in de vorm JJJJ",
        ],
        [
            "2038",
            ["year_before_future"],
            "Jaartal mag niet in de toekomst liggen",
        ],
    ];

    test.each(cases)('validateOne("%s", %j)', (value, rules, expected) => {
        expect(validateOne(value, rules)).toBe(expected);
    });
});

describe("validateMulti", () => {
    it("returns false if no errors", () => {
        const values = {
            bsn: "111222333",
            more: "cookies",
        };
        const rules = {
            bsn: ["required", "numeric", "bsn"],
            more: ["required", "minLength:4"],
        };

        expect(validateMulti(values, rules, [], [])).toBe(false);
    });

    it("returns false if no errors", () => {
        const values = {
            type: "bescas",
            location: "AR",
        };
        const rules = {
            location: ["required", "bescas_location"],
        };

        expect(validateMulti(values, rules, [], [])).toBe(false);
    });

    it("returns error if invalid island", () => {
        const values = {
            type: "bescas",
            location: "TE",
        };
        const rules = {
            location: ["required", "bescas_location"],
        };

        expect(validateMulti(values, rules, [], [])).toStrictEqual([
            {
                error: "De ingevoerde locatie is niet correct, toegestaande waardes zijn: AR, BO, CU, SA, SE, SM",
                key: "location",
            },
        ]);
    });

    it("returns error if field is missing", () => {
        const values = {
            bsn: "111222333",
        };
        const rules = {
            bsn: ["required", "numeric", "bsn"],
            more: ["required", "minLength:4"],
        };

        expect(validateMulti(values, rules, [], [])).toEqual([
            { key: "more", error: "Dit is een verplicht veld" },
        ]);
    });

    it("returns array of errors", () => {
        const values = {
            bsn: "42",
            tooMany: "cookies",
            not: "important",
        };
        const rules = {
            bsn: ["required", "numeric", "bsn"],
            tooMany: ["required", "maxLength:4"],
        };

        expect(validateMulti(values, rules, [], [])).toEqual([
            { key: "bsn", error: "Voer een geldig BSN in" },
            { key: "tooMany", error: "Voer maximaal 4 tekens in" },
        ]);
    });
});

describe("validateRecord", () => {
    createVaccineNameSelect();
    test('type: "bsn"', () => {
        const record = {
            type: "bsn",
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            { key: "date_of_vaccination", error: "Dit is een verplicht veld" },
            { key: "lot_number", error: "Dit is een verplicht veld" },
            { key: "vaccine_name", error: "Dit is een verplicht veld" },
            { key: "bsn", error: "Dit is een verplicht veld" },
            { key: "surname", error: "Dit is een verplicht veld" },
            { key: "date_of_birth", error: "Dit is een verplicht veld" },
            {
                key: "vaccine_name",
                error: "Voer een geldige G-Standaard vaccin-naam in",
            },
            {
                key: "lot_number",
                error: "Dit batchnummer bestaat niet voor dit vaccin",
            },
        ]);
    });

    test('type: "zorgnummer"', () => {
        const record = {
            type: "zorgnummer",
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            { key: "date_of_vaccination", error: "Dit is een verplicht veld" },
            { key: "lot_number", error: "Dit is een verplicht veld" },
            { key: "location", error: "Dit is een verplicht veld" },
            { key: "vaccine_name", error: "Dit is een verplicht veld" },
            { key: "zorgnummer", error: "Dit is een verplicht veld" },
            { key: "surname", error: "Dit is een verplicht veld" },
            { key: "date_of_birth", error: "Dit is een verplicht veld" },
            {
                key: "vaccine_name",
                error: "Voer een geldige G-Standaard vaccin-naam in",
            },
            {
                key: "lot_number",
                error: "Dit batchnummer bestaat niet voor dit vaccin",
            },
        ]);
    });

    test('type: "sedula"', () => {
        const record = {
            type: "sedula",
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            { key: "date_of_vaccination", error: "Dit is een verplicht veld" },
            { key: "lot_number", error: "Dit is een verplicht veld" },
            { key: "location", error: "Dit is een verplicht veld" },
            { key: "vaccine_name", error: "Dit is een verplicht veld" },
            { key: "sedula", error: "Dit is een verplicht veld" },
            { key: "date_of_birth", error: "Dit is een verplicht veld" },
            { key: "first_name", error: "Dit is een verplicht veld" },
            { key: "surname", error: "Dit is een verplicht veld" },
            { key: "island_code", error: "Dit is een verplicht veld" },
            { key: "street_name", error: "Dit is een verplicht veld" },
            {
                key: "vaccine_name",
                error: "Voer een geldige G-Standaard vaccin-naam in",
            },
            {
                key: "lot_number",
                error: "Dit batchnummer bestaat niet voor dit vaccin",
            },
        ]);
    });

    test('type: "no-opt-in"', () => {
        const record = {
            type: "no-opt-in",
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            { key: "date_of_vaccination", error: "Dit is een verplicht veld" },
            { key: "lot_number", error: "Dit is een verplicht veld" },
            { key: "location", error: "Dit is een verplicht veld" },
            { key: "vaccine_name", error: "Dit is een verplicht veld" },
            {
                key: "vaccine_name",
                error: "Voer een geldige G-Standaard vaccin-naam in",
            },
            {
                key: "lot_number",
                error: "Dit batchnummer bestaat niet voor dit vaccin",
            },
        ]);
    });

    test('type: "dossier"', () => {
        const record = {
            type: "dossier",
            lot_number: "",
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            { key: "bsn", error: "Dit is een verplicht veld" },
            { key: "date_of_birth", error: "Dit is een verplicht veld" },
            { key: "checked_bsn", error: "Dit is een verplicht veld" },
            { key: "health_declaration", error: "Dit is een verplicht veld" },
            { key: "date_of_vaccination", error: "Dit is een verplicht veld" },
            {
                key: "responsible_physician",
                error: "Dit is een verplicht veld",
            },
        ]);
    });

    test('type: "dossier-manual-input"', () => {
        const record = {
            type: "dossier-manual-input",
            lot_number: "",
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            { key: "bsn", error: "Dit is een verplicht veld" },
            { key: "date_of_birth", error: "Dit is een verplicht veld" },
            { key: "checked_bsn", error: "Dit is een verplicht veld" },
            { key: "health_declaration", error: "Dit is een verplicht veld" },
            { key: "date_of_vaccination", error: "Dit is een verplicht veld" },
            {
                key: "responsible_physician",
                error: "Dit is een verplicht veld",
            },
            { key: "surname", error: "Dit is een verplicht veld" },
            { key: "location", error: "Dit is een verplicht veld" },
        ]);
    });

    test('type: "dossier_vaccination"', () => {
        const record = {
            type: "dossier_vaccination",
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            { key: "dossier_id", error: "Dit is een verplicht veld" },
            { key: "vaccine_name", error: "Dit is een verplicht veld" },
            { key: "lot_number", error: "Dit is een verplicht veld" },
            { key: "date_of_vaccination", error: "Dit is een verplicht veld" },
            {
                key: "vaccine_name",
                error: "Voer een geldige G-Standaard vaccin-naam in",
            },
            {
                key: "lot_number",
                error: "Dit batchnummer bestaat niet voor dit vaccin",
            },
        ]);
    });

    test("no type", () => {
        const errors = validateRecord({}, "[]", "[]");
        expect(errors).toEqual([
            { key: "type", error: "Dit is een verplicht veld" },
            { key: "date_of_vaccination", error: "Dit is een verplicht veld" },
            { key: "lot_number", error: "Dit is een verplicht veld" },
            { key: "location", error: "Dit is een verplicht veld" },
            { key: "vaccine_name", error: "Dit is een verplicht veld" },
            {
                key: "vaccine_name",
                error: "Voer een geldige G-Standaard vaccin-naam in",
            },
            {
                key: "lot_number",
                error: "Dit batchnummer bestaat niet voor dit vaccin",
            },
        ]);
    });

    test("invalid date_of_vaccination", () => {
        const record = {
            type: "no-opt-in",
            date_of_vaccination: "01/09/2025",
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            {
                key: "date_of_vaccination",
                error: "Voer een geldige datum in, in de vorm JJJJ-MM-DD of DD-MM-JJJJ",
            },
            { key: "lot_number", error: "Dit is een verplicht veld" },
            { key: "location", error: "Dit is een verplicht veld" },
            { key: "vaccine_name", error: "Dit is een verplicht veld" },
            {
                key: "date_of_vaccination",
                error: "De toedieningsdatum kan niet in de toekomst plaatsvinden",
            },
            {
                key: "vaccine_name",
                error: "Voer een geldige G-Standaard vaccin-naam in",
            },
            {
                key: "lot_number",
                error: "Dit batchnummer bestaat niet voor dit vaccin",
            },
        ]);
    });

    // Disabled because of revert #916.
    // TODO: Perhaps reactivate in future.
    test.skip("date_of_vaccination too old", () => {
        const date_of_vaccination_max_days_old = 7;
        const record = {
            type: "dossier_vaccination",
            date_of_vaccination: "2022-01-01",
            date_of_vaccination_max_days_old: date_of_vaccination_max_days_old,
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            { key: "dossier_id", error: "Dit is een verplicht veld" },
            { key: "vaccine_name", error: "Dit is een verplicht veld" },
            { key: "lot_number", error: "Dit is een verplicht veld" },
            {
                key: "date_of_vaccination",
                error: __(
                    "Date of vaccination was more than :days days in the past",
                    {
                        days: date_of_vaccination_max_days_old,
                    },
                ),
            },
            {
                key: "vaccine_name",
                error: "Voer een geldige G-Standaard vaccin-naam in",
            },
            {
                key: "lot_number",
                error: "Dit batchnummer bestaat niet voor dit vaccin",
            },
        ]);
    });

    test("invalid selection_criterion", () => {
        const record = {
            type: "no-opt-in",
            selection_criterion: "bingo",
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            { key: "date_of_vaccination", error: "Dit is een verplicht veld" },
            { key: "lot_number", error: "Dit is een verplicht veld" },
            { key: "location", error: "Dit is een verplicht veld" },
            { key: "vaccine_name", error: "Dit is een verplicht veld" },
            {
                key: "selection_criterion",
                error: "Kies één van de voorgeschreven waarden",
            },
            {
                key: "vaccine_name",
                error: "Voer een geldige G-Standaard vaccin-naam in",
            },
            {
                key: "lot_number",
                error: "Dit batchnummer bestaat niet voor dit vaccin",
            },
        ]);
    });

    test("lot number matches vaccine name", () => {
        const record = {
            type: "no-opt-in",
            lot_number: lotNumberFoo,
            vaccinationBatches: JSON.stringify([
                {
                    product_name: productFoo,
                    lot_number: lotNumberFoo,
                },
                {
                    product_name: productBar,
                    lot_number: lotNumberBar,
                },
            ]),
        };
        const errors = validateRecord(record, "[]", "[]");
        expect(errors).toEqual([
            { key: "date_of_vaccination", error: "Dit is een verplicht veld" },
            { key: "location", error: "Dit is een verplicht veld" },
            { key: "vaccine_name", error: "Dit is een verplicht veld" },
            {
                key: "vaccine_name",
                error: "Voer een geldige G-Standaard vaccin-naam in",
            },
            {
                key: "lot_number",
                error: "Dit batchnummer bestaat niet voor dit vaccin",
            },
        ]);
    });
});

describe("isRequiredField", () => {
    it("should return false if no rule for field", () => {
        expect(isRequiredField("unknown_field", "bsn")).toBe(false);
    });

    it('should return true if field rules include "required"', () => {
        expect(isRequiredField("bsn", "bsn")).toBe(true);
    });

    it('should return false if field rules do not include "required"', () => {
        expect(isRequiredField("location", "bsn")).toBe(false);
    });
});
