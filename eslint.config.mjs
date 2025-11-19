import globals from "globals";
import js from "@eslint/js";
import prettierRecommended from "eslint-plugin-prettier/recommended";

export default [
    {
        ignores: [
            "vendor",
            "dist",
            "docs",
            "public/js",
            "tests/robot_framework",
        ],
    },
    prettierRecommended,
    js.configs.recommended,
    {
        rules: {
            "no-unused-vars": [
                "error",
                { argsIgnorePattern: "^_", caughtErrorsIgnorePattern: "^_" },
            ],
        },
    },
    {
        languageOptions: {
            globals: {
                ...globals.browser,
                __ENV: true,
            },
        },

        settings: {
            polyfills: ["TextDecoder"],
        },
    },
    {
        files: ["scripts/*.js", "**/*.config.js", "**/webpack.mix.js"],

        languageOptions: {
            globals: {
                ...globals.node,
            },
        },
    },
    {
        files: ["**/*.test.js"],

        languageOptions: {
            globals: {
                ...globals.jest,
                ...globals.node,
            },
        },
    },
    {
        files: ["k6/**/*.js"],

        languageOptions: {
            globals: {
                ...globals.node,
                __VU: true,
            },
        },
    },
];
