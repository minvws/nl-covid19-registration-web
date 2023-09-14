import getLocale from "./locale";

import nl from "../lang/nl.json";
import en from "../lang/en.json";

export default function translate(msg, replace = {}) {
    let locale = [];
    locale["en"] = en;
    locale["nl"] = nl;

    let translation = locale[getLocale()][msg] || msg;

    for (let placeholder in replace) {
        translation = translation.replace(
            new RegExp(`:${placeholder}`, "g"),
            replace[placeholder],
        );
    }

    return translation;
}
