import { getXSRFToken } from "./util";

export const fetchNotifications = async (route, pubkey = null) => {
    const options = getRequestOptions(getXSRFToken(), pubkey);
    const response = await fetch(route, options);
    if (response.ok) {
        return response.json();
    }
    throw new Error(`${response.status} ${response.statusText}`);
};

const getRequestOptions = (XSRFToken, pubkey) => ({
    credentials: "same-origin",
    headers: XSRFToken
        ? {
              "X-Requested-With": "XMLHttpRequest",
              "X-XSRF-TOKEN": XSRFToken,
              "X-PUBKEY": pubkey,
          }
        : { "X-Requested-With": "XMLHttpRequest", "X-PUBKEY": pubkey },
});
