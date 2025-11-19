import commonjs from "@rollup/plugin-commonjs";
import json from "@rollup/plugin-json";
import alias from "@rollup/plugin-alias";
import resolve from "@rollup/plugin-node-resolve";
import webWorkerLoader from "rollup-plugin-web-worker-loader";
import analyze from "rollup-plugin-analyzer";
import terser from "@rollup/plugin-terser";
import { fileURLToPath } from "url";
import { dirname, resolve as pathResolve } from "path";

const __filename = fileURLToPath(import.meta.url);
const __dirname = dirname(__filename);

const production = process.env.NODE_ENV === "production";

const polyfills = {
    path: "path-browserify",
    // NB: this is a *partial* polyfill, tailor-made to libsodium-wrappers.
    crypto: pathResolve(__dirname, "./resources/js/crypto-polyfill.js"),
};

export default [
    {
        input: ["resources/js/app.js"],
        output: {
            dir: "public/js",
            format: "iife",
            name: "app",
            sourcemap: true,
        },
        plugins: [
            commonjs(),
            json(),
            alias({ entries: polyfills }),
            resolve({ preferBuiltins: true, browser: true }),
            webWorkerLoader(),
            analyze({ summaryOnly: true }),
            production && terser({ mangle: false }),
        ],
    },
    {
        input: ["resources/js/signup/app.js"],
        output: {
            dir: "public/js/signup",
            format: "iife",
            name: "app",
            sourcemap: true,
        },
        plugins: [
            commonjs(),
            json(),
            alias({ entries: polyfills }),
            resolve({ preferBuiltins: true, browser: true }),
            webWorkerLoader(),
            analyze({ summaryOnly: true }),
            production && terser({ mangle: false }),
        ],
    },
    {
        input: ["resources/js/guest/app.js"],
        output: {
            dir: "public/js/guest",
            format: "iife",
            name: "app",
            sourcemap: true,
        },
        plugins: [
            commonjs(),
            json(),
            alias({ entries: polyfills }),
            resolve({ preferBuiltins: true, browser: true }),
            webWorkerLoader(),
            analyze({ summaryOnly: true }),
            production && terser({ mangle: false }),
        ],
    },
];
