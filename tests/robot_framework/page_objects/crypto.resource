* Settings *
Library     ${CURDIR}/../lib/crypto_helpers.py


* Keywords *
I decrypt the CMS message
    # TODO: Add KEY_HSM_TEST as argument
    ${DECRYPTED_JSON}   Decrypt CMS Message to JSON    ${ENCRYPTED_CMS}    secrets/hsm.key

    Log Dictionary      ${DECRYPTED_JSON}
    Log List            ${DECRYPTED_JSON.keys()}
    Log List            ${DECRYPTED_JSON.values()}
    Set Suite Variable  ${DECRYPTED_JSON}   ${DECRYPTED_JSON}

I decrypt and validate all CMS values
    ${USER}             Set Variable            ${USER_DICT["user"]}
    ${DECR_BSN}         Decrypt Json Value      ${DECRYPTED_JSON["bsn"]}
    ${DECR_BIRTHYEAR}   Decrypt Json Value      ${DECRYPTED_JSON["date_of_birth"]}
    ${DECR_NAME}        Decrypt Json Value      ${DECRYPTED_JSON["surname"]}
    ${DECR_VAC_DATE}    Decrypt Json Value      ${DECRYPTED_JSON["date_of_vaccination"]}
    ${DECR_LOT_NUMBER}  Decrypt Json Value      ${DECRYPTED_JSON["lot_number"]}
    ${DECR_SOURCE}      Decrypt Json Value      ${DECRYPTED_JSON["source"]}
    ${DECR_TYPE}        Decrypt Json Value      ${DECRYPTED_JSON["type"]}
    ${DECR_VACC_NR}     Decrypt Json Value      ${DECRYPTED_JSON["vaccination_number"]}
    ${DECR_VACC_NAME}   Decrypt Json Value      ${DECRYPTED_JSON["vaccine_name"]}

    Should Be Equal As Strings  ${USER["user_email"]}   ${DECRYPTED_JSON["registrant"]}
    Should Be Equal As Strings  ${USER["user_name"]}    ${DECRYPTED_JSON["registrant_name"]}
    Should Be Equal As Strings  ${USER["user_roll"]}    ${DECRYPTED_JSON["user_role"]}
    Should Be Equal As Strings  ${DECR_BSN}             ${INPUT_BSN}
    Should Be Equal As Strings  ${DECR_BIRTHYEAR}       ${INPUT_BIRTHYEAR}
    Should Be Equal As Strings  ${DECR_NAME}            ${INPUT_NAME}
    Should Be Equal As Strings  ${DECR_VACC_NAME}       ${INPUT_VACC_NAME}
    Should Be Equal As Strings  ${DECR_LOT_NUMBER}      ${INPUT_LOT_NR}
    Should Be Equal As Strings  ${DECR_VAC_DATE}        ${INPUT_VACC_DATE}
    Should Be Equal As Strings  ${DECR_SOURCE}          web
    Should Be Equal As Strings  ${DECR_TYPE}            bsn
    Should Be Equal As Strings  ${DECR_VACC_NR}         1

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

Decrypt CMS Message to JSON
    [Arguments]    ${ENCRYPTED_CMS}    ${PRIVATE_KEY_PATH}
    [Documentation]    Decrypts a CMS message to JSON using the private key at the given path.
    ...                The CMS message is expected to be in PEM format.

    ${command}          Set Variable        echo '${ENCRYPTED_CMS}' | openssl cms -decrypt -aes-256-cbc -inform pem -inkey ${PRIVATE_KEY_PATH}
    Run Process         ${command}          shell=True          alias=decrypt_cms
    ${stdout}           ${stderr}           Get Process Result  decrypt_cms  stdout=True  stderr=True
    Should Be Empty     ${stderr}           Error decrypting CMS blob in Robot Framework: ${stderr}.
    ${DECRYPTED_JSON}   Evaluate            json.loads($stdout)
    [Return]            ${DECRYPTED_JSON}

