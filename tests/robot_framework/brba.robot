* Settings *
Library     Browser     jsextension=${CURDIR}/lib/playwright_module.js
Library     ${CURDIR}/lib/crypto_helpers.py
Library     Collections
# Library     DebugLibrary
Library     PostgreSQLDB
Library     Process
Library     OperatingSystem
Library     OTP
Library     String

Force Tags      BRBA
Suite Setup     Suite Setup Steps
Suite Teardown  Close Browser


* Variables *
# ${url_env}          https://web.acc.brba.nl
${url_env}          http://localhost:8000
${url_login}        ${url_env}/login
${url_vaccination}  ${url_env}/vaccinations/create

${user_name}        Robot
${user_email}       test@email.com
${user_password}    password1234!
${user_roll}        registrant

${INPUT_BSN}            999990007
${INPUT_BIRTHYEAR}      1987
${INPUT_NAME}           Rick Sanchez
${INPUT_VACC_NAME}      COVID-19 VACCIN MODERNA INJVLST 0,5ML
${INPUT_LOT_NR}         300042698
${INPUT_VACC_YEAR}      2021
${INPUT_VACC_MONTH}     12
${INPUT_VACC_DAY}       31


* Test Cases *
1. Login to BRBA using 2FA
    Given I login to BRBA
    When I input 2FA
    Then I am logged in

2. Register a new vaccination
    When I register a new vaccination
    Then I see a confirmation message
    And I see the new registered vaccine in the db
    And I see decrypted value


* Keywords *
I see decrypted value
    ${command}          Set Variable    echo '${ENCRYPTED_CMS}' | openssl cms -decrypt -aes-256-cbc -inform pem -inkey hsm.key
    Run Process         ${command}      shell=True          alias=decrypt_cms
    ${stdout}           ${stderr}       Get Process Result  decrypt_cms  stdout=True  stderr=True
    Should Be Empty     ${stderr}       Error decrypting CMS blob in Robot Framework: ${stderr}.
    ${DECRYPTED_JSON}   Evaluate        json.loads($stdout)
    
    Log Dictionary      ${DECRYPTED_JSON}
    Log List  ${DECRYPTED_JSON.keys()}
    Log List  ${DECRYPTED_JSON.values()}

    Should Be Equal As Strings  ${user_email}   ${DECRYPTED_JSON["registrant"]}
    Should Be Equal As Strings  ${user_name}    ${DECRYPTED_JSON["registrant_name"]}
    Should Be Equal As Strings  ${user_roll}    ${DECRYPTED_JSON["user_role"]}

    ${DECR_BSN}         Decrypt Json Value      ${DECRYPTED_JSON["bsn"]}
    ${DECR_BIRTHYEAR}   Decrypt Json Value      ${DECRYPTED_JSON["date_of_birth"]}
    ${DECR_NAME}        Decrypt Json Value      ${DECRYPTED_JSON["surname"]}
    ${DECR_VAC_DATE}    Decrypt Json Value      ${DECRYPTED_JSON["date_of_vaccination"]}
    ${DECR_LOT_NUMBER}  Decrypt Json Value      ${DECRYPTED_JSON["lot_number"]}
    ${DECR_SOURCE}      Decrypt Json Value      ${DECRYPTED_JSON["source"]}
    ${DECR_TYPE}        Decrypt Json Value      ${DECRYPTED_JSON["type"]}
    ${DECR_VACC_NR}     Decrypt Json Value      ${DECRYPTED_JSON["vaccination_number"]}
    ${DECR_VACC_NAME}   Decrypt Json Value      ${DECRYPTED_JSON["vaccine_name"]}

    # ${DECR_AGB_CODE}    Decrypt Json Value      ${DECRYPTED_JSON["agb_code"]}
    # ${DECR_APPLICATOR}  Decrypt Json Value      ${DECRYPTED_JSON["applicator"]}
    # ${DECR_APP_FUNC}    Decrypt Json Value      ${DECRYPTED_JSON["applicator_function"]}
    # ${DECR_FILENAME}    Decrypt Json Value      ${DECRYPTED_JSON["filename"]}  # CSV import
    # ${DECR_FIRST_NAME}  Decrypt Json Value      ${DECRYPTED_JSON["first_name"]}
    # ${DECR_ISLAND}      Decrypt Json Value      ${DECRYPTED_JSON["island_code"]}
    # ${DECR_LOCATION}    Decrypt Json Value      ${DECRYPTED_JSON["location"]}
    # ${DECR_NOTE}        Decrypt Json Value      ${DECRYPTED_JSON["note"]}
    # ${DECR_PREFIX}      Decrypt Json Value      ${DECRYPTED_JSON["prefix_surname"]}
    # ${DECR_ROW_NUMBER}  Decrypt Json Value      ${DECRYPTED_JSON["row_number"]}  # CSV import
    # ${DECR_SEDULA}      Decrypt Json Value      ${DECRYPTED_JSON["sedula"]}
    # ${DECR_SELECTION}   Decrypt Json Value      ${DECRYPTED_JSON["selection_criterion"]}
    # ${DECR_STREET}      Decrypt Json Value      ${DECRYPTED_JSON["street_name"]}
    # ${DECR_BOOSTER}     Decrypt Json Value      ${DECRYPTED_JSON["vaccination_booster"]}
    # ${DECR_ZORGNUMMER}  Decrypt Json Value      ${DECRYPTED_JSON["zorgnummer"]}

    Should Be Equal As Strings  ${DECR_BSN}         ${INPUT_BSN}
    Should Be Equal As Strings  ${DECR_BIRTHYEAR}   ${INPUT_BIRTHYEAR}
    Should Be Equal As Strings  ${DECR_NAME}        ${INPUT_NAME}
    Should Be Equal As Strings  ${DECR_VACC_NAME}   ${INPUT_VACC_NAME}
    Should Be Equal As Strings  ${DECR_LOT_NUMBER}  ${INPUT_LOT_NR}
    Should Be Equal As Strings  ${DECR_VAC_DATE}    ${INPUT_VACC_YEAR}-${INPUT_VACC_MONTH}-${INPUT_VACC_DAY}
    Should Be Equal As Strings  ${DECR_SOURCE}      web
    Should Be Equal As Strings  ${DECR_TYPE}        bsn
    Should Be Equal As Strings  ${DECR_VACC_NR}     1

Suite Setup Steps
    Connect To Postgresql   ci_db_test  postgres  postgres  localhost
    Create New BRBA User
    New Browser     chromium
    New Page
    Log All Browser Requests
    Go To           ${url_login}    10s

Create New BRBA User
    ${command}          Set Variable    php artisan user:create "${user_email}" "${user_name}" "${user_password}"  # | grep -o "[A-Z0-9]\{16\}"
    Run Process         ${command}      shell=True          alias=create_user
    ${stdout}           ${stderr}       Get Process Result  create_user  stdout=True  stderr=True
    Should Be Empty     ${stderr}       Error creating user: ${user_email} in Robot Framework!
    ${OTP_CODE}     Get Regexp Matches  ${stdout}   [A-Z0-9]{16}
    Set Suite Variable  ${OTP_CODE}     ${OTP_CODE[0]}

I login to BRBA
    Go To       ${url_login}
    Fill Text       id=email        ${user_email}      # %{USERNAME_BRBA}
    Fill Secret     id=password     ${user_password}   # %{PASSWORD_BRBA}
    Click           xpath=//form/button
    Wait Until Network Is Idle

I input 2FA
    ${OTP_TOKEN}=   Get OTP         ${OTP_CODE}     # %{OTP_SECRET_BRBA}
    Fill Secret     id=code         ${OTP_TOKEN}
    Click           xpath=//form/button

I am logged in
    Get Text    //html  *=  Ingelogd als: ${user_name}

I register a new vaccination
    Go To       ${url_vaccination}
    Fill Text           id=bsn                  ${INPUT_BSN}
    Fill Text           id=date_of_birth        ${INPUT_BIRTHYEAR}
    Fill Text           id=surname              ${INPUT_NAME}
    Type Text           id=date_of_vaccination  ${INPUT_VACC_MONTH}${INPUT_VACC_DAY}${INPUT_VACC_YEAR}
    Select Options By   id=vaccine_name  value  ${INPUT_VACC_NAME}
    Check Checkbox      id=vaccination_number_1
    Type Text           id=lot_number           ${INPUT_LOT_NR}
    Take Screenshot     fullPage=True
    Click               xpath=//form/button
    Take Screenshot     fullPage=True

I see the new registered vaccine in the db
    ${vaccinations}         Execute Sql String Mapped   select * from vaccinations
    Should Not Be Empty     ${vaccinations}
    Log Dictionary          ${vaccinations[0]}
    Set Suite Variable      ${ENCRYPTED_CMS}   ${vaccinations[0]["registration"]}

I see a confirmation message
    Get Text    .confirmation  *=  Vaccinatie geregistreerd
    ...  No confirmation found for registered vaccination!
