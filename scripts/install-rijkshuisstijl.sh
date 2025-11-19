#!/usr/bin/env bash

cd "$(dirname -- "$0")/.."
if ! grep -q "^@minvws:registry=" .npmrc; then
    echo "@minvws:registry=https://npm.pkg.github.com" >> .npmrc
fi
npm install @minvws/nl-rdo-rijksoverheid-ui-theme@v0.1.0-beta.2
mkdir -p public/theme
echo "npm root: $(npm root)"
cp "$(npm root)"/@minvws/nl-rdo-rijksoverheid-ui-theme/img/{favicon.ico,ro-logo.svg} public/theme/
