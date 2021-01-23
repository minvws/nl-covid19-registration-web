const path = require("path");

module.exports = {
    mode: "production",
    entry: {
        script: "./src/script.js",
    },
    output: {
        path: path.resolve(__dirname, "dist"),
        libraryTarget: "commonjs",
        filename: "brba.bundle.js",
    },
    module: {
        rules: [{ test: /\.js$/, use: "babel-loader" }],
    },
    target: "web",
    externals: [/k6(\/.*)?/, "../resources/js/*"],
    resolve: {
        fallback: {
            buffer: require.resolve("buffer/"),
        },
    },
};
