* Settings *
Resource        ../page_objects/general.resource
Force Tags      BRBA  CI  vaccinations
Suite Setup     Suite Setup Login   BRBA  user
Suite Teardown  Suite Teardown Steps


* Test Cases *
Register new vaccination
    When I register a new vaccination
    Then I see a confirmation message
    And I see a vaccination in db
    When I decrypt the CMS message
    Then I decrypt and validate all CMS values

Register new vaccination at create-old
    When I register a new vaccination at create-old
    Then I see a confirmation message
    And I see a vaccination in db
    When I decrypt the CMS message
    Then I decrypt and validate all CMS values

# Regster new vaccination using CSV

Vaccination number and booster is as defined in env variables
    [Tags]  variables
    Go To  ${base_url}/vaccinations/create
    ${ENV_INITIAL}      Get File        .env
    ${DOSE_NUMBER}      Get Element Count    //input[@name="vaccination_number"]  ==  12
    Append To File      .env    \nVACCINATION_NUMBERS_AVAILABLE=8
    Append To File      .env    \nVACCINATION_NUMBERS_BOOSTERS_AVAILABLE=4
    Sleep  2s
    Reload
    ${DOSE_NUMBER}      Get Element Count    //input[@name="vaccination_number"]  ==  14
    Create File         .env    ${ENV_INITIAL}
    Sleep  2s
    Reload
    ${DOSE_NUMBER}      Get Element Count    //input[@name="vaccination_number"]  ==  12
    [Teardown]          RestoreEnvFile  ${ENV_INITIAL}

* Keywords *
RestoreEnvFile
    [Arguments]     ${data}
    Create File     .env    ${data}
    Sleep  2s

BRBA validate inputs
    [Arguments]  ${bsn}  ${byear}  ${vacc_date}  ${validation_msg}
    When I register a new vaccination
    ...  birth_date=${byear}
    ...         bsn=${bsn}
    ...   vacc_date=${vacc_date}
    Then I see validation error: ${validation_msg}

| *Test Case*                                  |                      | *bsn*     | *byear* | *vacc_date* | *validation_msg*                                                                |
| BSN invalid when random number               | BRBA validate inputs | 12345678  | 2000    | 2022-01-01  | Voer een geldig BSN in                                                          |
# | Birthyear invalid when < 12 years            | BRBA validate inputs | 999990007 | 2022    | 2022-01-01  | Persoon dient minstens 12 jaar oud te zijn                                      |
| Vaccine date invalid when < birthday         | BRBA validate inputs | 999990007 | 2022    | 2021-01-20  | De toedieningsdatum kan niet vroeger zijn dan het geboortejaar                  |
| Vaccine date invalid when < manufacture date | BRBA validate inputs | 999990007 | 2000    | 2019-01-01  | De datum van de vaccinatie is voor de begindatum van dit vaccin.                |
