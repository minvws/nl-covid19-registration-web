import { getXSRFToken } from "./util";

export const fetchNotifications = async (route) => {
    const options = getRequestOptions(getXSRFToken());
    const response = await fetch(route, options);
    if (response.ok) {
        return response.json();
    }
    throw new Error(`${response.status} ${response.statusText}`);
};

const getRequestOptions = (XSRFToken) => ({
    credentials: "same-origin",
    headers: XSRFToken
        ? { "X-Requested-With": "XMLHttpRequest", "X-XSRF-TOKEN": XSRFToken }
        : { "X-Requested-With": "XMLHttpRequest" },
});
