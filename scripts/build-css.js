#!/usr/bin/env node

/**
 * Compile resources/scss/main.scss to public/css/main.css.
 * Copy (nested) assets to public/theme.
 */

const fs = require("node:fs/promises");
const path = require("path");
const sass = require("sass");

const nodeModules = path.resolve(__dirname, "../node_modules");
const inDir = path.resolve(__dirname, "../resources/scss");
const outDir = path.resolve(__dirname, "../public/css");
const assetDir = path.resolve(__dirname, "../public/theme");
const postcss = require("postcss")()
    .use(
        require("postcss-copy")({
            dest: assetDir,
            template: "[name].[ext]",
        }),
    )
    .use(require("autoprefixer")())
    .use(require("cssnano")());

(async () => {
    await fs.mkdir(outDir, { recursive: true });
    await fs.mkdir(assetDir, { recursive: true });
    const batch = [compile("app.scss"), compile("theme.scss")];
    if (await isInstalled("@minvws/nl-rdo-rijksoverheid-ui-theme")) {
        batch.push(compile("theme-rijkshuisstijl.scss"));
    } else {
        console.error(
            'Skipping theme-rijkshuisstijl.scss, "@minvws/nl-rdo-rijksoverheid-ui-theme" not installed.',
        );
    }
    await Promise.all(batch);
})().catch((error) => {
    console.error(error);
    process.exit(1);
});

async function compile(filename) {
    console.error("Compiling", filename);
    const from = path.resolve(inDir, filename);
    const to = path.resolve(outDir, filename.replace(/scss$/, "css"));
    const compiled = sass.compile(from, { loadPaths: [nodeModules] });
    const result = await postcss.process(compiled.css, { from, to });
    await fs.writeFile(to, result.css);
}

async function isInstalled(packageName) {
    try {
        await fs.access(path.resolve(nodeModules, packageName));
        return true;
    } catch (_) {
        return false;
    }
}
