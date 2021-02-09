import sodium from "libsodium-wrappers";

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

export const decryptValue = async (value, pubkey, privatekey) => {
    await sodium.ready;
    return await sodium.crypto_box_seal_open(
        sodium.from_hex(value),
        pubkey,
        privatekey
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
    Uint8Array.from(window.atob(input), (c) => c.charCodeAt(0));

const uint8ArrayToBase64 = (input) =>
    window.btoa(
        input.reduce((acc, char) => acc + String.fromCharCode(char), "")
    );
