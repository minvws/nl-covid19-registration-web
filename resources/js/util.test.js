import {
    getXSRFToken,
    getFormData,
    chunkArray,
    debounce,
    invertCase,
    disableCheckbox,
} from "./util";

const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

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

describe("getFormData", () => {
    it("should get input values by name", () => {
        const form = document.createElement("form");
        form.innerHTML = `
            <input name="one" value="value one">
            <input id="one" name="two" value="value two">`;

        expect(getFormData(form)).toEqual({
            one: "value one",
            two: "value two",
        });
    });

    it("should get value from select", () => {
        const form = document.createElement("form");
        form.innerHTML = `
            <select name="this choice">
                <option value="is">Cheese</option>
                <option value="hard" selected>Cookies</option>
            </select>`;
        expect(getFormData(form)).toEqual({
            "this choice": "hard",
        });
    });

    it("should get value from radio group", () => {
        const form = document.createElement("form");
        form.innerHTML = `
            <input name="same" type="radio" value="not" checked id="same-1"> <label for="same-1">Not</label>
            <input name="same" type="radio" value="the same" id="same-2"> <label for="same-2">The same</label>`;

        expect(getFormData(form)).toEqual({
            same: "not",
        });
    });
});

describe("chunkArray", () => {
    const cases = [
        [[1, 2, 3], 10, [[1, 2, 3]]],
        [[1, 2, 3], 10, [[1, 2, 3]]],
        [[1, 2, 3], 2, [[1, 2], [3]]],
        [[1, 2, 3], 2, [[1, 2], [3]]],
    ];

    test.each(cases)("chunkArray(%j, %n) => %j", (arr, size, expected) => {
        expect(chunkArray(arr, size)).toEqual(expected);
    });
});

describe("debounce", () => {
    it("should not call until after delay", async () => {
        const fn = jest.fn();
        const debounced = debounce(fn, 100);
        debounced();
        debounced();
        debounced();
        expect(fn).toHaveBeenCalledTimes(0);
        await wait(100);
        expect(fn).toHaveBeenCalledTimes(1);
    });

    it("should use last args", async () => {
        const fn = jest.fn();
        const debounced = debounce(fn, 10);
        debounced(1);
        debounced(2);
        debounced(3);
        await wait(20);
        expect(fn).toHaveBeenCalledWith(3);
    });
});

describe("disableCheckbox", () => {
    it("should be enabled", async () => {
        const checkbox = document.createElement("input");
        checkbox.setAttribute("type", "checkbox");
        checkbox.checked = false;

        disableCheckbox(checkbox, false);

        expect(checkbox).toHaveProperty("disabled", false);
        expect(checkbox).toHaveProperty("checked", false);
    });

    it("should uncheck checkbox when disabled", async () => {
        const checkbox = document.createElement("input");
        checkbox.setAttribute("type", "checkbox");
        checkbox.checked = true;

        disableCheckbox(checkbox);

        expect(checkbox).toHaveProperty("disabled", true);
        expect(checkbox).toHaveProperty("checked", false);
    });
});

test.each([
    ["abcdEFG", "ABCDefg"],
    ["0123", "0123"],
    ["áäéëúü", "ÁÄÉËÚÜ"],
    ["ÐÆØ", "ðæø"],
])("invertCase(%j) == %j", (input, expected) => {
    expect(invertCase(input)).toEqual(expected);
});
