import getLocale from "./locale";

import nl from "../lang/nl.json";
import en from "../lang/en.json";

export default function translate(msg) {
    let locale = [];
    locale["en"] = en;
    locale["nl"] = nl;
    return locale[getLocale()][msg] || msg;
}
