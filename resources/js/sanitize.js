/**
 * Remove superfluous PII data from user input.
 */
export const sanitizeRecord = (registration) => {
    if (
        registration.type === "dossier" ||
        registration.type === "inspection_request" ||
        registration.type == "dossier-manual-input" ||
        registration.type == "audit_trail_person"
    ) {
        return registration;
    }

    // Clone to avoid mutating input
    const result = Object.assign({}, registration);

    if (registration.type === "dossier_vaccination") {
        delete result.qr_code_or_dossier_id;
        return result;
    }

    if (registration.type === "bsn") {
        result.zorgnummer = "";
        return result;
    }

    if (registration.type === "zorgnummer") {
        result.bsn = "";
        return result;
    }

    result.bsn = "";
    result.zorgnummer = "";
    result.surname = "";
    return result;
};
