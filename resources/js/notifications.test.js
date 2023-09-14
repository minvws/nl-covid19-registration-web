import { enableFetchMocks } from "jest-fetch-mock";
enableFetchMocks();

jest.mock("./util", () => ({
    __esModule: true,
    getXSRFToken: jest.fn(),
}));

import { fetchNotifications } from "./notifications";
import { getXSRFToken } from "./util";

beforeEach(() => {
    fetch.resetMocks();
    getXSRFToken.mockReset();
});

describe("fetchNotifications", () => {
    it("should fetch the given route", async () => {
        fetch.mockResponseOnce("false");

        await fetchNotifications("/some-notifications-route", "testKey");

        expect(fetch).toHaveBeenCalledTimes(1);
        expect(fetch).toHaveBeenCalledWith("/some-notifications-route", {
            credentials: "same-origin",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "X-PUBKEY": "testKey",
            },
        });
    });

    it("should set X-XSRF-TOKEN header if cookie is set", async () => {
        fetch.mockResponseOnce("false");
        getXSRFToken.mockReturnValue("b21ub21ub20=");

        await fetchNotifications("/notifications/poll");

        expect(fetch).toHaveBeenCalledTimes(1);
        expect(fetch).toHaveBeenCalledWith("/notifications/poll", {
            credentials: "same-origin",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "X-PUBKEY": null,
                "X-XSRF-TOKEN": "b21ub21ub20=",
            },
        });
    });

    it("should resolve with reponse body", async () => {
        fetch.mockResponseOnce("false");
        await expect(fetchNotifications("/notifications/poll")).resolves.toBe(
            false,
        );

        fetch.mockResponseOnce("true");
        await expect(fetchNotifications("/notifications/poll")).resolves.toBe(
            true,
        );

        fetch.mockResponseOnce('{"some":"other json response"}');
        await expect(
            fetchNotifications("/notifications/poll"),
        ).resolves.toEqual({
            some: "other json response",
        });
    });

    it("should reject on non-2xx response", async () => {
        fetch.mockResponseOnce("Sorry, server temporarily unavailable", {
            status: 503,
        });
        await expect(fetchNotifications("/notifications/poll")).rejects.toThrow(
            "503 Service Unavailable",
        );
    });
});
