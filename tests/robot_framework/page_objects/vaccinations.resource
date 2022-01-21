* Variables *
${INPUT_BSN}            999990007
${INPUT_BIRTHYEAR}      1987
${INPUT_NAME}           Rick Sanchez
${INPUT_VACC_NAME}      COVID-19 VACCIN MODERNA INJVLST 0,5ML
${INPUT_LOT_NR}         300042698
${INPUT_VACC_YEAR}      2021
${INPUT_VACC_MONTH}     12
${INPUT_VACC_DAY}       31


* Keywords *
I register a new vaccination
    Go To               ${url_vaccination}
    Fill Text           id=bsn                  ${INPUT_BSN}
    Fill Text           id=date_of_birth        ${INPUT_BIRTHYEAR}
    Fill Text           id=surname              ${INPUT_NAME}
    Fill Text           id=date_of_vaccination  ${INPUT_VACC_YEAR}-${INPUT_VACC_MONTH}-${INPUT_VACC_DAY}
    Select Options By   id=vaccine_name  value  ${INPUT_VACC_NAME}
    Check Checkbox      id=vaccination_number_1
    Type Text           id=lot_number           ${INPUT_LOT_NR}
    Take Screenshot     fullPage=True
    Click               xpath=//form/button
    Sleep  3s
    Take Screenshot     fullPage=True

I see a confirmation message
    Get Text    .confirmation  *=  Vaccinatie geregistreerd
    ...  No confirmation found for registered vaccination!
    Take Screenshot   fullPage=True

I see a vaccination in db
    ${vaccinations}         Execute Sql String Mapped   select * from vaccinations
    Should Not Be Empty     ${vaccinations}
    Log Dictionary          ${vaccinations[0]}
    Set Suite Variable      ${ENCRYPTED_CMS}   ${vaccinations[0]["registration"]}
