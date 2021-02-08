import trans from "./translate";
import getLocale from "./locale";

jest.mock("./locale", () => {
    return jest.fn();
});

const messageEn = "Password";
const messageNl = "Wachtwoord";

getLocale.mockImplementation(() => "nl");

describe("translateMessages", () => {
    it("translates to a value from a given key", () => {
        expect(trans("Password")).toBe(messageNl);
    });
    it("uses the correct locale", () => {
        getLocale.mockImplementation(() => "en");
        expect(trans("Password")).toBe(messageEn);
    });
    it("falls back to key if translated value is missing", () => {
        const message = "This message does not exist.";
        expect(trans(message)).toBe(message);
    });
});
