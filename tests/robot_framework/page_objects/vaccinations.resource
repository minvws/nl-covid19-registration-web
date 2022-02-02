* Variables *
${INPUT_BSN}            999990007
${INPUT_BIRTHYEAR}      1987
${INPUT_NAME}           Rick Sanchez
${INPUT_VACC_NAME}      COVID-19 VACCIN MODERNA INJVLST 0,5ML
${INPUT_LOT_NR}         300042698
${INPUT_VACC_DATE}      2021-12-31


* Keywords *
I register a new vaccination
    Go To               ${url_vaccination}
    Fill Text           id=bsn                  ${INPUT_BSN}
    Fill Text           id=date_of_birth        ${INPUT_BIRTHYEAR}
    Fill Text           id=surname              ${INPUT_NAME}
    Fill Text           id=date_of_vaccination  ${INPUT_VACC_DATE}
    Select Options By   id=vaccine_name  value  ${INPUT_VACC_NAME}
    Check Checkbox      id=vaccination_number_1
    Type Text           id=lot_number           ${INPUT_LOT_NR}
    Take Screenshot     fullPage=True
    Click               id=submitVaccination
    Sleep  3s
    Take Screenshot     fullPage=True

I see a confirmation message
    Get Text    //html  *=  Vaccinatie geregistreerd
    ...  No confirmation found for registered vaccination!
    Take Screenshot   fullPage=True

I see a vaccination in db
    ${vaccinations}         Execute Sql String Mapped   select * from vaccinations
    Should Not Be Empty     ${vaccinations}
    Log Dictionary          ${vaccinations[0]}
    Set Suite Variable      ${ENCRYPTED_CMS}   ${vaccinations[0]["registration"]}

I create a dossier
    Go To   ${url_create_dossier}
    Fill Text       id=bsn              ${INPUT_BSN}
    Fill Text       id=date_of_birth    1987-12-31
    Click           id=requestData
    Fill Text       id=first_name       Rick
    Fill Text       id=surname          Sanchez
    Fill Text       id=location         Madurodam
    Check Checkbox  id=checked_bsn
    Check Checkbox  id=health_declaration
    ${DATE_TODAY}   Get Current Date            result_format=%Y-%m-%d 
    Fill Text       id=date_of_vaccination      ${DATE_TODAY}
    Fill Text       id=responsible_physician    12345678
    Click           id=submitDossier

I see the dossier_id
    Sleep       2s
    ${DOSSIER_ID}       Get Text        id=confirm_dossier_id
    Set Suite Variable  ${DOSSIER_ID}

I register vaccination and link to dossier
    Go To           ${url_vaccination}
    Fill Text       id=qr_code_or_dossier_id    ${DOSSIER_ID}
    Fill Text       id=lot_number               EJ6795
    ${DATE_TODAY}   Get Current Date            result_format=%Y-%m-%d 
    Fill Text       id=date_of_vaccination      ${DATE_TODAY}
    Take Screenshot     fullPage=true
    Click           id=submitVaccination
