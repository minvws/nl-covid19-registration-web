import commonjs from "@rollup/plugin-commonjs";
import dotenv from "rollup-plugin-dotenv";
import json from "@rollup/plugin-json";
import polyfills from "rollup-plugin-node-polyfills";
import resolve from "@rollup/plugin-node-resolve";
import { minify } from "terser";
import { obfuscate, getOptionsByPreset } from "javascript-obfuscator";
import analyze from "rollup-plugin-analyzer";

const production = process.env.NODE_ENV !== "development";

export default {
    input: ["resources/js/app.js"],
    output: {
        dir: "dist/js",
        format: "iife",
        name: "app",
        sourcemap: !production,
    },
    plugins: [
        commonjs(),
        dotenv(),
        json(),
        polyfills(),
        resolve({ preferBuiltins: true, browser: true }),
        analyze({ summaryOnly: true }),
        production && obfuscator(),
    ],
};

function obfuscator(config) {
    config = Object.assign(
        {},
        getOptionsByPreset("default"),
        { selfDefending: true },
        config
    );
    return {
        name: "obfuscator",
        async renderChunk(code) {
            code = (await minify(code)).code;
            code = obfuscate(code, config).getObfuscatedCode();
            return { code };
        },
    };
}
