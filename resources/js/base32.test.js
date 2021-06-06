import { normalizeBase32, isValidBase32 } from "./base32";

test.each([
    ["ABCDEF", "ABCDEF"],
    ["abcdef", "ABCDEF"],
    ["ab-cd-ef", "ABCDEF"], // NB: hyphens are allowed and should be ignored, but we remove them just in case
    ["abcdef \t\n", "ABCDEF"], // NB: whitespace is not allowed, so let's be similarly helpful here
    ["ilo110", "110110"],
    ["123u", "123U"],
    ["úá©ëþäç", "ÚÁ©ËÞÄÇ"], // technically this is completely wrong, but let's leave that to isValidBase32
])("normalizeBase32(%j) == %j", (input, expected) => {
    expect(normalizeBase32(input)).toBe(expected);
});

test.each([
    ["abcdef", true],
    ["ilo110", true],
    ["abc-def", true],
    ["abcdefU", true], // check symbol is allowed as final symbol...
    ["Uabcdef", false], // ...but not elsewhere in the string
    ["abcdef$", true], // NB: we don't actually verify the check symbol
    ["úá©ëþäç", false],
])("isValidBase32(%j) == %j", (input, expected) => {
    expect(isValidBase32(input)).toBe(expected);
});
