import { getXSRFToken } from "./util";

let mockCookie = jest.fn();
Object.defineProperty(document, "cookie", { get: mockCookie });

describe("getXSRFToken", () => {
    const expected = "b21ub21ub20=";
    const cases = [
        // valid
        ["XSRF-TOKEN=b21ub21ub20%3D", expected],
        ["other=token;XSRF-TOKEN=b21ub21ub20%3D", expected],
        ["XSRF-TOKEN=b21ub21ub20%3D;other=token", expected],
        [" other=token", undefined],
        ["other=XSRF-TOKEN", undefined],
        // invalid, but we want to be forgiving
        [" XSRF-TOKEN=b21ub21ub20%3D ; other=token", expected],
        ["XSRF-TOKEN=b21ub21ub20=", expected],
    ];

    it.each(cases)("%s", (input, expectedOutput) => {
        mockCookie.mockReturnValue(input);
        expect(getXSRFToken()).toBe(expectedOutput);
    });
});
