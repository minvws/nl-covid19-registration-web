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
Resource    ${CURDIR}/rabbitmq.resource


* Variables *
&{ENV_DICT}     local=http://localhost:8000
...             brba_acc=https://web.acc.brba.nl
# ...             zkvi_acc=https://web.acc.zkvi.nl


* Keywords *
Suite Setup Steps: ${APP_MODE}
    I set app_mode to: ${APP_MODE}
    Setup Database
    I create a new user: user
    I create a new user: admin
    Set base url

Suite Teardown Steps
    Close And Log Browser Console
    ${LOG_FILE}  List Directory  storage/logs   *.log  True
    IF  ${LOG_FILE}
        ${LARAVEL_LOGS}     Get File    storage/logs/laravel.log
        Log     ${LARAVEL_LOGS}
        Copy File           storage/logs/laravel.log    ${OUTPUT DIR}
    END
    ${LARAVEL_ENV_FILE}     Get File    .env
    Log     ${LARAVEL_ENV_FILE}
    Copy File           .env    ${OUTPUT DIR}

Close And Log Browser Console
    ${BROWSER_LOGS}     Close Page
    Log     ${BROWSER_LOGS}
    Close Browser

Setup Database
    ${ENV_FILE}         Get File    .env
    ${DB_PORT_LINE}     Get Lines Containing String  ${ENV_FILE}  DB_PORT
    Connect To Postgresql   ci_db_test  postgres  postgres  localhost  dbport=${DB_PORT_LINE.split("=")[1]}
    Run Process     php artisan migrate:fresh --seed
    ...             shell=True      alias=clean_db
#    Execute Plpgsql Script     tests/robot_framework/sql/insert_agb.sql

Setup Browser
    New Browser     chromium    headless=${headless}     args=["--ignore-certificate-errors"]
    New Context     acceptDownloads=True
    New Page        ${base_url}
    Log All Browser Requests

Setup Browser And Wait
    Setup Browser
    Wait Until Network Is Idle

Suite Setup Login
    [Arguments]  ${APP_NAME}  ${USER}
    Suite Setup Steps: ${APP_NAME}
    Setup Browser
    I login as user: ${USER}

Suite Setup E2E Login
    [Arguments]  ${USER}=brba_acc
    Set base url    ${USER}
    Setup Browser

Suite Setup WO Login: ${APP_NAME}
    Suite Setup Steps: ${APP_NAME}
    Setup Browser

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

RabbitMQ Setup Steps
    Suite Setup Steps: BRBA
    Setup Browser
    Connect To RabbitMQ
