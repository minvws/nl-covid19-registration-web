// Crockford base 32. See https://www.crockford.com/base32.html.
const symbols = "0123456789ABCDEFGHJKMNPQRSTVWXYZ*~$=U".split("");
const replace = { I: 1, L: 1, O: 0 };
const drop = /[-\s]/;

/**
 * @param {string} input
 * @return {boolean}
 */
export const isValidBase32 = (input) => {
    input = normalizeBase32(input);
    for (let i = 0; i < input.length; i++) {
        const index = symbols.indexOf(input[i]);
        if (index == -1) return false;
        if (index > 31) return i === input.length - 1;
    }
    return true;
};

/**
 * @param {string} input
 * @return {string}
 */
export const normalizeBase32 = (input) => {
    let result = "";
    for (let char of input) {
        if (drop.test(char)) continue;
        char = char.toUpperCase();
        result += char in replace ? replace[char] : char;
    }
    return result;
};
