import { getXSRFToken } from "./util";

/**
 * Validate data using backend requests
 *
 * @param records
 * @param routes
 * @return boolean|string
 */
export const validateAgbCodes = async (records, routes) => {
    // filter out the agb codes
    const agbCodes = [];
    for (let index = 0; index < records.length; index++) {
        const record = records[index];
        if (!record.agb_code) continue;
        agbCodes.push({
            agb_code: record.agb_code,
            row: index,
        });
    }
    const token = getXSRFToken();
    return await fetch(routes.agbCode, {
        credentials: "same-origin",
        headers: token
            ? {
                  "Content-Type": "application/json",
                  "X-Requested-With": "XMLHttpRequest",
                  "X-XSRF-TOKEN": token,
              }
            : {
                  "Content-Type": "application/json",
                  "X-Requested-With": "XMLHttpRequest",
              },
        method: "POST",
        body: JSON.stringify({
            vaccinations: agbCodes,
        }),
    }).then((response) => {
        return response.json();
    });
};
