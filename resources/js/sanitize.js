/**
 * Remove superfluous PII data from user input.
 */
export const sanitizeRecord = (registration) => {
    if (
        registration.type === "dossier" ||
        registration.type == "dossier-manual-input"
    ) {
        return registration;
    }
    if (registration.type === "dossier_vaccination") {
        const result = Object.assign({}, registration);
        delete result.qr_code_or_dossier_id;
        return result;
    }
    if (registration.type === "bsn") {
        return Object.assign({}, registration, { zorgnummer: "" });
    }
    if (registration.type === "zorgnummer") {
        return Object.assign({}, registration, { bsn: "" });
    }
    return Object.assign({}, registration, {
        bsn: "",
        zorgnummer: "",
        surname: "",
    });
};
