* Settings *
Resource        ../page_objects/general.resource
Force Tags      ZKVI  CI  vaccinations  dossier
Suite Setup     Suite Setup Login   ZKVI  user
Suite Teardown  Suite Teardown Steps


* Test Cases *
Create a new dossier
    When I create a dossier
    Then I see the dossier_id

Register vaccination and link to dossier
    When I register vaccination and link to dossier
    Then I see a confirmation message

Register new vaccination using CSV
    [Tags]  test
    I add dossiers by uploading csv

* Keywords *
ZKVI dossier inputs
    [Arguments]  ${bsn}  ${birth_date}  ${vacc_date}  ${agb_code}  ${validation_msg}
    When I create a dossier
    ...         bsn=${bsn}
    ...  birth_date=${birth_date}
    ...   vacc_date=${vacc_date}
    ...    agb_code=${agb_code}
    Then I see validation error: ${validation_msg}

ZKVI vaccination inputs
    [Arguments]  ${dossier}  ${validation_msg}
    When I create a dossier
    And I see the dossier_id
    And I register vaccination and link to dossier  dossier=${dossier}
    Then I see validation error: ${validation_msg}

| *Test Case*                                  |                     | *bsn*     | *birth_date* | *vacc_date* | *agb_code* | *validation_msg*                                                                          |
| BSN invalid when random number               | ZKVI dossier inputs | 12345678  | 2000-01-01   | 2022-01-01  | 12345678   | Voer een geldig BSN in                                                                    |
# | Birthyear invalid when < 12 years            | ZKVI dossier inputs | 999990007 | 2020-01-01   | 2022-01-01  | 12345678   | Persoon dient minstens 12 jaar oud te zijn                                                |
| Birthyear invalid when in future             | ZKVI dossier inputs | 999990007 | 2024-01-01   | 2022-01-01  | 12345678   | Deze datum kan niet in de toekomst plaatsvinden en moet een geldige datum zijn dd-mm-yyyy |

| Vaccine date invalid when < manufacture date | ZKVI dossier inputs | 999990007 | 2000-01-01   | 2015-01-01  | 12345678   | De toedieningsdatum kan niet vroeger zijn dan vaccinaties werden geïntroduceerd           |
# | Vaccine date invalid when < birthday         | ZKVI dossier inputs | 999990007 | 2000-01-01   | 1999-01-01  | 12345678   | De toedieningsdatum kan niet vroeger zijn dan het geboortejaar                            |
| AGB code invalid when length < 8             | ZKVI dossier inputs | 999990007 | 2000-01-01   | 2022-01-01  | 1234567    | Voer minimaal 8 cijfers in                                                                 |
| AGB code invalid when length > 8             | ZKVI dossier inputs | 999990007 | 2000-01-01   | 2022-01-01  | 123456789  | Voer maximaal 8 cijfers in                                                                 |

| Vaccination invalid when dossier id invalid  | ZKVI vaccination inputs | 123456 | Dossier id is niet geldig |
