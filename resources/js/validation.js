/* global Iodine */
import "@kingshott/iodine";

Iodine.addRule("bsn", (value) => {
    let char_count = value.length;
    let sum = 0;
    for (let i = 1; i < 10; i++) {
        let amount = value.charAt(i - 1);
        if (i === 9) {
            sum -= amount * (10 - i);
        } else {
            sum += amount * (10 - i);
        }
    }
    return sum % 11 === 0 && char_count === 9;
});

Iodine.setErrorMessages({
    bsn: "Geen valide BSN",
    required: "Verplicht veld",
    numeric: "Niet-numerische waarde ingevoerd",
    minimum: `Minimaal [PARAM] tekens verwacht`,
    maximum: `Maximaal [PARAM] tekens verwacht`,
});

export const validate = (value, rules) => {
    const result = Iodine.is(value, rules);
    return result === true ? true : Iodine.getErrorMessage(result);
};
