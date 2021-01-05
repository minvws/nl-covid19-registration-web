import { validateField, validateForm } from "./validation";

describe("validateField", () => {
    const cases = [
        ["111222333", ["bsn"], false],
        ["123456782", ["bsn"], false],
        ["123456789", ["bsn"], "Voer een geldig BSN in"],
        ["anything", ["required"], false],
        ["", ["required"], "Dit is een verplicht veld"],
        ["1234", ["numeric"], false],
        ["kaas", ["numeric"], "Voer een numerische waarde in"],
        ["a", ["minimum:1"], false],
        ["a", ["minimum:2"], "Voer minimaal 2 tekens in"],
        ["kaas", ["maximum:4"], false],
        ["kaaskoekjes", ["maximum:4"], "Voer maximaal 4 tekens in"],
        ["ja", ["maximum:1"], "Voer maximaal 1 tekens in"], // meh
        ["kaas", ["in:kaas,koekjes"], false],
        ["4", ["in:1,2,3"], "Kies één van de voorgeschreven waarden"],
        ["1900", ["year_of_birth"], false],
        ["2021", ["year_of_birth"], false],
        ["1899", ["year_of_birth"], "Voer een geldig geboortejaar in"],
        ["2022", ["year_of_birth"], "Voer een geldig geboortejaar in"],
    ];

    test.each(cases)('validateField("%s", %j)', (value, rules, expected) => {
        expect(validateField(value, rules)).toBe(expected);
    });
});

describe("validateForm", () => {
    it("returns false if no errors", () => {
        const values = {
            bsn: "111222333",
            more: "cookies",
        };
        const rules = {
            bsn: ["required", "numeric", "bsn"],
            more: ["required", "minimum:4"],
        };

        expect(validateForm(values, rules)).toBe(false);
    });

    it("returns array of errors", () => {
        const values = {
            bsn: "42",
            tooMany: "cookies",
            not: "important",
        };
        const rules = {
            bsn: ["required", "numeric", "bsn"],
            tooMany: ["required", "maximum:4"],
        };

        expect(validateForm(values, rules)).toEqual([
            { key: "bsn", error: "Voer een geldig BSN in" },
            { key: "tooMany", error: "Voer maximaal 4 tekens in" },
        ]);
    });
});
