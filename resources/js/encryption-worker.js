import { encryptedFields, encryptValue, parsePubkey } from "./encryption";

self.addEventListener("message", (e) => {
    encryptMessage(e.data)
        .then((rows) => postMessage({ type: "success", data: rows }))
        .catch((err) => {
            console.error(err);
            postMessage({ type: "error" });
        });
});

async function encryptMessage(data) {
    const parsedPubKey = parsePubkey(data.key);
    const rows = data.rows;

    for (let index = 0; index < rows.length; index++) {
        for (const field of encryptedFields) {
            if (rows[index][field] === undefined) rows[index][field] = "";
            rows[index][field] = await encryptValue(
                rows[index][field],
                parsedPubKey,
            );
        }
        rows[index]["pubkey"] = data.key;
        postMessage({
            type: "rowEncrypted",
            row: rows[index],
        });
    }

    return rows;
}
