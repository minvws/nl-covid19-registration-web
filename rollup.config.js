import commonjs from "@rollup/plugin-commonjs";
import dotenv from "rollup-plugin-dotenv";
import json from "@rollup/plugin-json";
import alias from "@rollup/plugin-alias";
import resolve from "@rollup/plugin-node-resolve";
import { minify } from "terser";
import { obfuscate, getOptionsByPreset } from "javascript-obfuscator";
import analyze from "rollup-plugin-analyzer";
import webWorkerLoader from "rollup-plugin-web-worker-loader";

const production = process.env.NODE_ENV !== "development";
const obfuscationEnabled = process.env.OBFUSCATE === "true";

const polyfills = {
    path: "path-browserify",
    // NB: this is a *partial* polyfill, tailor-made to libsodium-wrappers.
    crypto: require.resolve("./resources/js/crypto-polyfill.js"),
};

export default {
    input: ["resources/js/app.js"],
    output: {
        dir: "dist/js",
        format: "iife",
        name: "app",
        sourcemap: !production,
    },
    plugins: [
        webWorkerLoader(),
        commonjs(),
        dotenv(),
        json(),
        alias({ entries: polyfills }),
        resolve({ preferBuiltins: true, browser: true }),
        analyze({ summaryOnly: true }),
        production && optimize(),
    ],
};

function optimize() {
    return {
        name: "obfuscator",
        async renderChunk(code) {
            code = (await minify(code)).code;
            if (obfuscationEnabled) {
                code = obfuscate(code, obfuscatorConfig()).getObfuscatedCode();
            }
            return { code };
        },
    };
}

function obfuscatorConfig() {
    return Object.assign({}, getOptionsByPreset("default"), {
        selfDefending: true,
    });
}
