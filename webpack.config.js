const path = require('path');
const WebpackObfuscator = require('webpack-obfuscator');

module.exports = {
    resolve: {
        alias: {
            '@': path.resolve('resources/js'),
        },
    },
    node: {
        fs: 'empty'
    },
    plugins: [
        new WebpackObfuscator ({
            rotateStringArray: true,
            // selfDefending: true,
            // shuffleStringArray: true,
            // simplify: true,
            // splitStrings: true,
            // splitStringsChunkLength: 5,
            // stringArray: true,
        }),
    ]
};
