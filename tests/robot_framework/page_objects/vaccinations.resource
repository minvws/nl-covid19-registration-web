* Variables *
${INPUT_BIRTHYEAR}      1950
${INPUT_BSN}            999990007
${INPUT_NAME}           XXX-Aansluittest-A
${INPUT_VACC_NAME}      COVID-19 VACCIN MODERNA INJVLST 0,5ML
${INPUT_LOT_NR}         300042698
${INPUT_VACC_DATE}      2021-12-31


* Keywords *
I register a new vaccination
    [Arguments]  ${birth_date}=${INPUT_BIRTHYEAR}
    ...                 ${bsn}=${INPUT_BSN}
    ...           ${vacc_date}=${INPUT_VACC_DATE}
    Go To               ${base_url}/vaccinations/create
    Click               id=share-with-rivm-type-yes
    Click               id=type_bsn
    Fill Text           id=bsn                  ${bsn}
    Fill Text           id=date_of_birth        ${birth_date}
    Fill Text           id=surname              ${INPUT_NAME}
    Fill Text           id=date_of_vaccination  ${vacc_date}
    Select Options By   id=vaccine_name  value  ${INPUT_VACC_NAME}
    Type Text           id=lot_number           ${INPUT_LOT_NR}
    Click               id=repeat-vaccination-no
    Click               id=vaccination_number_1
    Take Screenshot     fullPage=True
    debug
    Click               id=submitVaccination
    Sleep  3s
    Take Screenshot     fullPage=True

I check notifications
    Sleep  10s
    Go To                 ${base_url}/notifications
    Wait Until Network Is Idle
    # Get Text  //body  *=  Geen nieuwe notificaties
    Take Screenshot       fullPage=True

I register a new vaccination at create-old
    [Arguments]  ${birth_date}=${INPUT_BIRTHYEAR}
    ...                 ${bsn}=${INPUT_BSN}
    ...           ${vacc_date}=${INPUT_VACC_DATE}
    Go To               ${base_url}/vaccinations/create-old
    Fill Text           id=date_of_birth        ${birth_date}
    Fill Text           id=bsn                  ${bsn}
    Fill Text           id=surname              ${INPUT_NAME}
    Fill Text           id=date_of_vaccination  ${vacc_date}
    Select Options By   id=vaccine_name  value  ${INPUT_VACC_NAME}
    Check Checkbox      id=vaccination_number_1
    Type Text           id=lot_number           ${INPUT_LOT_NR}
    Take Screenshot     fullPage=True
    Click               id=submitVaccination
    Sleep  3s
    Take Screenshot     fullPage=True


I see a confirmation message
    Get Text    //html  *=  Vaccinatie verzonden. Let op: er vindt nu gegevenscontrole plaats. U ontvangt een melding als een registratie niet verwerkt kan worden.
    ...  No confirmation found for registered vaccination!
    Take Screenshot   fullPage=True

I see validation error: ${ERR_MSG}
    Get Text    //body  *=  ${ERR_MSG}
    ...     Expected validation message on screen, but nothing found for: ${ERR_MSG}

I see a vaccination in db
    ${vaccinations}         Execute Sql String Mapped   select * from vaccinations
    Should Not Be Empty     ${vaccinations}
    Should Not Be Empty     ${vaccinations[0]["registration"]}  registration field in vaccination is empty
    Log Dictionary          ${vaccinations[0]}
    Set Suite Variable      ${ENCRYPTED_CMS}   ${vaccinations[0]["registration"]}

I create a dossier
    [Arguments]  ${bsn}=${INPUT_BSN}
    ...   ${birth_date}=1987-12-31
    ...    ${vacc_date}=TODAY
    ...     ${agb_code}=12345678
    Go To       ${base_url}/dossier/create
    Fill Text       id=bsn              ${bsn}
    Fill Text       id=date_of_birth    ${birth_date}
    Click           id=requestData
    Fill Text       id=first_name       Rick
    Fill Text       id=surname          Sanchez
    Fill Text       id=location         Madurodam
    Check Checkbox  id=checked_bsn
    Check Checkbox  id=health_declaration
    IF   "${vacc_date}" == "TODAY"
        ${vacc_date}   Get Current Date            result_format=%Y-%m-%d
    END
    Fill Text       id=date_of_vaccination      ${vacc_date}
    Fill Text       id=responsible_physician    ${agb_code}
    Click           id=repeat-vaccination-no
    Click           id=vaccination_number_1
    Click           id=submitDossier

I see the dossier_id
    Sleep       2s
    ${DOSSIER_ID}       Get Text        id=confirm_dossier_id
    Set Suite Variable  ${DOSSIER_ID}

I register vaccination and link to dossier
    [Arguments]  ${dossier}=${DOSSIER_ID}
    Go To           ${base_url}/vaccinations/dossier
    Fill Text       id=qr_code_or_dossier_id    ${dossier}
    Fill Text       id=lot_number               EJ6795
    ${DATE_TODAY}   Get Current Date            result_format=%Y-%m-%d
    Fill Text       id=date_of_vaccination      ${DATE_TODAY}
    Take Screenshot     fullPage=true
    Click           id=submitVaccination

I add dossiers by uploading csv
    [Arguments]  ${file_name}=voorbeeld-dossiers.csv
    Go To  ${base_url}/dossier/import
    Wait Until Network Is Idle
    Upload File By Selector   id=csvfile   ${EXECDIR}/public/examples/${file_name}
    Wait Until Network Is Idle

I see no validation errors
    ${error_div}  Get Classes  div.error  contains  hidden
    ...   message=Error found on page after uploading file.
    Click  xpath=//form[@id='import-dossier-csv']//button
    sleep  2s

I see vaccination batch error: ${validation_msg}
    IF  "${validation_msg}"
        @{validations}      Split String  ${validation_msg}  ;
        FOR  ${message}  IN  @{validations}
            Get Text        id=csv-error  *=  ${message}
        END
    END
