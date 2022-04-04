* Settings *
Library     Browser     jsextension=${CURDIR}/../lib/playwright_module.js  run_on_failure=Browser Failure
Library     Collections
Library     DateTime
Library     DebugLibrary
Library     PostgreSQLDB
Library     Process
Library     OperatingSystem
Library     OTP
Library     String

Resource    ${CURDIR}/crypto.resource
Resource    ${CURDIR}/login.resource
Resource    ${CURDIR}/users.resource
Resource    ${CURDIR}/vaccinations.resource


* Variables *
&{ENV_DICT}        local=http://localhost:8000
# ...             hkvi_acc=https://web.acc.brba.nl
# ...             kvtb_acc=https://web.acc.zkvi.nl


* Keywords *
Suite Setup Steps: ${APP_MODE}
    I set app_mode to: ${APP_MODE}
    Setup Database
    I create a new user: user
    I create a new user: admin
    Set base url

BRBA Teardown Steps
    Close Browser

Setup Database
    ${ENV_FILE}         Get File    .env
    ${DB_PORT_LINE}     Get Lines Containing String  ${ENV_FILE}  DB_PORT
    Connect To Postgresql   ci_db_test  postgres  postgres  localhost  dbport=${DB_PORT_LINE.split("=")[1]}
    Run Process     php artisan migrate:fresh --seed
    ...             shell=True      alias=clean_db
    Execute Plpgsql Script     tests/robot_framework/sql/insert_agb.sql

Setup Browser
    New Browser     chromium    headless=${headless}
    New Context     acceptDownloads=True
    New Page        ${base_url}
    Log All Browser Requests

Suite Setup Login
    [Arguments]  ${APP_NAME}  ${USER}
    Suite Setup Steps: ${APP_NAME}
    Setup Browser
    I login as user: ${USER}

Set base url
    [Arguments]     ${ENV}=local
    Set Suite Variable  ${base_url}     ${ENV_DICT["${ENV}"]}

Browser Failure
    Take Screenshot  filename=EMBED  fullPage=true

I set app_mode to: ${APP_NAME}
    # Unix
    ${command}      Set Variable    sed -i 's/APP_NAME=.*/APP_NAME=${APP_NAME}/g' .env
    ${command2}     Set Variable    sed -i 's/APP_MODE=.*/APP_MODE=${APP_NAME}/g' .env
    # MacOS
    # ${command}      Set Variable    sed -i '' -e 's/APP_NAME=.*/APP_NAME=${APP_NAME}/g' .env
    # ${command2}     Set Variable    sed -i '' -e 's/APP_MODE=.*/APP_MODE=${APP_NAME}/g' .env
    Run Process     ${command}      shell=True          alias=change_app_name
    Run Process     ${command2}     shell=True          alias=change_app_mode
    Sleep  1s
