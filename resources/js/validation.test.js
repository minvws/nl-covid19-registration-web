import { validate } from "./validation";

const cases = [
    ["111222333", ["bsn"], true],
    ["123456782", ["bsn"], true],
    ["123456789", ["bsn"], "Geen valide BSN"],
    ["anything", ["required"], true],
    ["", ["required"], "Verplicht veld"],
    ["1234", ["numeric"], true],
    ["kaas", ["numeric"], "Niet-numerische waarde ingevoerd"],
    ["a", ["minimum:1"], true],
    ["a", ["minimum:2"], "Minimaal 2 tekens verwacht"],
    ["kaas", ["maximum:4"], true],
    ["kaaskoekjes", ["maximum:4"], "Maximaal 4 tekens verwacht"],
    ["ja", ["maximum:1"], "Maximaal 1 tekens verwacht"], // meh
];

test.each(cases)('validate("%s", %j)', (value, rules, expected) => {
    expect(validate(value, rules)).toBe(expected);
});
