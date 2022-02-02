* Settings *
Library     Browser     jsextension=${CURDIR}/../lib/playwright_module.js
Library     Collections
Library     DateTime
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
Suite Setup Steps: ${APP_MODE}
    I set app_mode to: ${APP_MODE}
    Clean And Seed Database
    Connect To Postgresql   ci_db_test  postgres  postgres  localhost
    I create a new user: user
    I create a new user: admin

BRBA Teardown Steps
    Close Browser

Clean And Seed Database
    ${command}      Set Variable    php artisan migrate:fresh --seed
    Run Process     ${command}      shell=True          alias=clean_db

Setup Browser
    New Browser     chromium    #headless=False
    New Page
    Log All Browser Requests
    Go To           ${url_login}    10s

I set app_mode to: ${APP_NAME}
    # Unix
    ${command}      Set Variable    sed -i 's/APP_NAME=.*/APP_NAME=${APP_NAME}/g' .env
    ${command2}     Set Variable    sed -i 's/APP_MODE=.*/APP_MODE=${APP_NAME}/g' .env
    # MacOS
    # ${command}      Set Variable    sed -i '' -e 's/APP_NAME=.*/APP_NAME=${APP_NAME}/g' .env
    # ${command2}     Set Variable    sed -i '' -e 's/APP_MODE=.*/APP_MODE=${APP_NAME}/g' .env
    Run Process     ${command}      shell=True          alias=change_app_name
    Run Process     ${command2}     shell=True          alias=change_app_mode
