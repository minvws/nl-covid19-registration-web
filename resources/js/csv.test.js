import { readFileSync } from "fs";
import { basename, resolve } from "path";

import { parseCsvFile, ParseError, ValidationError } from "./csv";

describe("parseCsvFile", () => {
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
        ["./__test/invalid-selection-criterion.csv"],
    ];

    test.each(validationErrorCases)("ValidationError: %s", async (filename) => {
        const file = readMockFile(filename);
        await expect(parseCsvFile(file)).rejects.toThrow(ValidationError);
    });

    const validCases = [["./__test/valid.csv"]];
    test.each(validCases)("valid: %s", async (filename) => {
        const file = readMockFile(filename);
        await expect(parseCsvFile(file)).resolves.toEqual(expect.any(Array));
    });
});

function readMockFile(filename) {
    const data = readFileSync(resolve(__dirname, filename), "utf-8");
    return new File([data], basename(filename), { type: "text/csv" });
}
