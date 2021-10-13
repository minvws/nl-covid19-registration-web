// TextDecoder polyfill
import "fast-text-encoding";

import sodium from "libsodium-wrappers";
import base64 from "base-64";

// Form fields to be encrypted
export const encryptedFields = [
    "type",
    "source",
    "bsn",
    "zorgnummer",
    "surname",
    "date_of_birth",
    "date_of_vaccination",
    "lot_number",
    "location",
    "vaccine_name",
    "vaccination_number",
    "vaccination_number_3_booster",
    "applicator",
    "agb_code",
    "applicator_function",
    "selection_criterion",
    "note",
    "filename",
    "row_number",
    "first_name",
    "prefix_surname",
    "island_code",
    "street_name",
    "sedula",
    "reason",
    "registrant",
    "health_declaration",
    "health_declaration_notes",
    "role",
    "responsible_physician",
];

export const parsePubkey = (base64) => {
    const buffer = base64ToUint8Array(base64);
    if (buffer.length !== 32) {
        throw new Error("Invalid pubkey");
    }
    return Object.defineProperties(
        {
            keyType: "x25519",
            publicKey: true,
            getBuffer() {
                return this.buffer;
            },
        },
        { buffer: { enumerable: false, value: buffer } }
    );
};

export const encryptValue = async (value, pubkey) => {
    if (!pubkey || !pubkey.getBuffer) {
        throw new Error("Invalid pubkey");
    }
    await sodium.ready;
    const result = await sodium.crypto_box_seal(value, pubkey.getBuffer());
    return uint8ArrayToBase64(result);
};

const utf8Decoder = new TextDecoder("utf-8");

export const decryptValue = async (value, pubkey, privatekey) => {
    await sodium.ready;
    return utf8Decoder.decode(
        await sodium.crypto_box_seal_open(
            sodium.from_hex(value),
            pubkey,
            privatekey
        )
    );
};

export const generateKeyPair = async () => {
    await sodium.ready;
    return await sodium.crypto_box_keypair();
};

export const toHex = (value) => {
    return sodium.to_hex(value);
};

const base64ToUint8Array = (input) =>
    Uint8Array.from(base64.decode(input), (c) => c.charCodeAt(0));

const uint8ArrayToBase64 = (input) =>
    base64.encode(
        input.reduce((acc, char) => acc + String.fromCharCode(char), "")
    );
