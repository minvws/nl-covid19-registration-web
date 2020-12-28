const path = require("path");
const WebpackObfuscator = require("webpack-obfuscator");

const production = process.env.NODE_ENV !== "development";

const obfuscatorConfig = {
    rotateStringArray: true,
    // selfDefending: true,
    // shuffleStringArray: true,
    // simplify: true,
    // splitStrings: true,
    // splitStringsChunkLength: 5,
    // stringArray: true,
};

module.exports = {
    resolve: {
        alias: {
            "@": path.resolve("resources/js"),
        },
    },
    node: {
        fs: "empty",
    },
    plugins: production ? [new WebpackObfuscator(obfuscatorConfig)] : [],
    devtool: "source-map",
};
