import {
    normalizeField,
    normalizeRecord,
    normalizeQrJson,
    vaccineCsvHeaderMapping,
    vaccineCsvNormalizeHeader,
} from "./normalize";

describe("normalizeField", () => {
    const cases = [
        ["type", "bsn", "bsn"],
        ["type", "BSN", "bsn"],
        ["type", " BSN ", "bsn"],
        ["type", "zorgnummer", "zorgnummer"],
        ["type", "  Zorgnummer  ", "zorgnummer"],
        ["type", "ZNR", "zorgnummer"],
        ["type", "no-opt-in", "no-opt-in"],
        ["type", " No-Optin ", "no-opt-in"],
        ["type", "no opt-in", "no-opt-in"],
        ["type", "OPTOUT", "no-opt-in"],
        ["type", "Opt-Out", "no-opt-in"],
        ["type", "opt out", "no-opt-in"],
        ["type", "  UNKNOWN  ", "unknown"],
        ["bsn", " 111222333 ", "111222333"],
        ["bsn", "111 222 333", "111222333"],
        ["surname", "   Jansen  ", "Jansen"],
        ["date_of_birth", "1970", "1970"],
        ["date_of_birth", " 1970-01-01 ", "1970-01-01"],
        ["date_of_birth", "1970/01/01 ", "1970-01-01"],
        ["date_of_birth", "13/12/1970 ", "1970-12-13"],
        ["date_of_birth", "13-12-1970 ", "1970-12-13"],
        ["date_of_vaccination", "1970-01-01", "1970-01-01"],
        ["date_of_vaccination", "1970/01/01", "1970-01-01"],
        ["date_of_vaccination", "13/12/1970", "1970-12-13"],
        ["date_of_vaccination", "1-1-1970 ", "1970-01-01"],
        ["note", "  preserve\n  whitespace", "  preserve\n  whitespace"],
        ["lot_number", " 12345 ", "12345"],
        ["vaccination_number", " 12345 ", "12345"],
        ["applicator", " Henk ", "Henk"],
        ["applicator_function", " apply(trollface) ", "apply(trollface)"],
        ["selection_criterion", "1", "1"],
        ["selection_criterion", " 2 ", "2"],
        ["selection_criterion", "medisch", "1"],
        ["selection_criterion", "Beroeps", "2"],
        ["selection_criterion", "  beroep ", "2"],
        ["selection_criterion", "Leeftijd", "3"],
        ["selection_criterion", "LEEG", ""],
        ["vaccine_name", " test ", "test"],
        ["vaccine_name", '"""test"""', "test"],
        ["vaccine_name", '"""test', '"""test'],
        ["vaccine_name", 2924528, "COVID-19 VACCIN PFIZER INJVLST 0,3ML"],
        ["vaccine_name", "2924528", "COVID-19 VACCIN PFIZER INJVLST 0,3ML"],
        ["vaccine_name", "00002924528", "COVID-19 VACCIN PFIZER INJVLST 0,3ML"],
    ];

    test.each(cases)(
        'normalizeField("%s", "%s") => "%s"',
        (field, input, expected) => {
            expect(normalizeField(field, input)).toBe(expected);
        }
    );
});

describe("normalizeRecord", () => {
    it("should normalize all fields", () => {
        const normalized = normalizeRecord({
            type: "ZNR",
            selection_criterion: "Beroep",
            date_of_vaccination: "2020/1/8",
        });
        expect(normalized).toEqual({
            type: "zorgnummer",
            selection_criterion: "2",
            date_of_vaccination: "2020-01-08",
        });
    });

    it("should limit DOB to 1931 for bescas", () => {
        const normalized = normalizeRecord({
            type: "bescas",
            date_of_birth: "1920",
        });
        expect(normalized).toEqual({
            type: "bescas",
            date_of_birth: "1931",
        });
    });

    it("should not mutate input", () => {
        const input = {
            type: "bescas",
            date_of_birth: "1920",
        };
        Object.freeze(input);
        normalizeRecord(input);
    });

    it("should derive vaccination_booster from vaccination_number /^BSd+$/", () => {
        const normalized = normalizeRecord({
            vaccination_number: "BS02",
        });
        expect(normalized).toEqual({
            vaccination_booster: "2",
        });
    });
});

test.each([
    ["not json", "not json"],
    [
        '{"dossier_id":"AAAAAA","date_of_vaccination":"2021-05-01","label":"Henk de Vries"}',
        '{"dossier_id":"AAAAAA","date_of_vaccination":"2021-05-01","label":"Henk de Vries"}',
    ],
    [
        '{"DOSSIER_ID":"aaaaaa","DATE_OF_VACCINATION":"2021-05-01","LABEL":"hENK DE vRIES"}',
        '{"dossier_id":"AAAAAA","date_of_vaccination":"2021-05-01","label":"Henk de Vries"}',
    ],
    [
        '  \t {  "ANY" \t  : "cAPITALIZED json"   }  ',
        '  \t {  "any" \t  : "Capitalized JSON"   }  ',
    ],
])("normalizeQrJson(%j) == %j", (input, expected) => {
    expect(normalizeQrJson(input)).toEqual(expected);
});

describe("vaccineCsvHeaderMapping", () => {
    it("Should have unique keys", () => {
        let isUnique = true;

        // Combine all keys and aliases into 1 array
        const allHeaderPossibilities = Object.keys(vaccineCsvHeaderMapping);
        Object.values(vaccineCsvHeaderMapping).forEach((value) => {
            if (value.aliases) {
                value.aliases.forEach((alias) => {
                    allHeaderPossibilities.push(alias);
                });
            }
        });

        // Check if the header possibilities are unique
        isUnique =
            new Set(allHeaderPossibilities).size ===
            allHeaderPossibilities.length;

        expect(isUnique).toBe(true);
    });
});

describe("vaccineCsvNormalizeHeader", () => {
    it.each([
        ["bron", "source"],
        ["bSn", "bsn"],
        ["burger_service_nummer", "bsn"],
        ["healthcare_number", "zorgnummer"],
        ["Healthcare Number", "zorgnummer"],
        ["selectie_criterium", "selection_criterion"],
        ["unknown_header", "unknown_header"],
    ])('Is normalized ("%s") => "%s"', (field, expected) => {
        expect(vaccineCsvNormalizeHeader(field)).toBe(expected);
    });
});
