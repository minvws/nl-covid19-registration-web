* Settings *
Library     Browser     jsextension=${CURDIR}/../lib/playwright_module.js
Library     Collections
# Library     DebugLibrary
Library     PostgreSQLDB
Library     Process
Library     OTP
Library     String

Resource    ${CURDIR}/crypto.resource
Resource    ${CURDIR}/login.resource
Resource    ${CURDIR}/users.resource
Resource    ${CURDIR}/vaccinations.resource


* Keywords *
BRBA Suite Setup Steps
    Connect To Postgresql   ci_db_test  postgres  postgres  localhost
    I create a new user: user
    I create a new user: admin

BRBA Teardown Steps
    Close Browser
    ${command}      Set Variable    php artisan migrate:fresh --seed
    Run Process     ${command}      shell=True          alias=clean_db

Setup Browser
    New Browser     chromium    #headless=False
    New Page
    Log All Browser Requests
    Go To           ${url_login}    10s
