import { sanitizeRecord } from "./sanitize";

describe("sanitizeRecord", () => {
    const cases = [
        [
            'type: "bsn"',
            {
                type: "bsn",
                bsn: "111222333",
                zorgnummer: "12345",
                date_of_birth: "1970",
                surname: "Jansen",
            },
            {
                type: "bsn",
                bsn: "111222333",
                zorgnummer: "",
                date_of_birth: "1970",
                surname: "Jansen",
            },
        ],
        [
            'type: "zorgnummer"',
            {
                type: "zorgnummer",
                bsn: "111222333",
                zorgnummer: "12345",
                date_of_birth: "1970",
                surname: "Jansen",
            },
            {
                type: "zorgnummer",
                bsn: "",
                zorgnummer: "12345",
                date_of_birth: "1970",
                surname: "Jansen",
            },
        ],
        [
            'type: "no-opt-in"',
            {
                type: "no-opt-in",
                bsn: "111222333",
                zorgnummer: "12345",
                date_of_birth: "1970",
                surname: "Jansen",
            },
            {
                type: "no-opt-in",
                bsn: "",
                zorgnummer: "",
                date_of_birth: "1970",
                surname: "",
            },
        ],
    ];
    test.each(cases)("%s", (_name, input, expected) => {
        expect(sanitizeRecord(input)).toEqual(expected);
    });

    it("should not mutate input", () => {
        const input = {
            type: "no-opt-in",
            bsn: "111222333",
            zorgnummer: "12345",
            date_of_birth: "1970",
            surname: "Jansen",
        };
        Object.freeze(input);
        sanitizeRecord(input);
    });
});
