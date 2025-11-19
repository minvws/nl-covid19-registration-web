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
    [Tags]  csv
    I add dossiers by uploading csv
    I see no validation errors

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

Register invalid vaccination batch
    [Arguments]  ${csv_batch}  ${validation_msg}
    I add dossiers by uploading csv     ${csv_batch}
    Sleep   5s
    Take Screenshot    fullPage=True
    Then I see vaccination batch error: ${validation_msg}


| *Test Cases*                                 |                     | *bsn*     | *birth_date* | *vacc_date* | *agb_code* | *validation_msg*                                                                          |
| BSN invalid when random number               | ZKVI dossier inputs | 12345678  | 2000-01-01   | 2022-01-01  | 12345678   | Voer een geldig BSN in                                                                    |
# | Birthyear invalid when < 12 years            | ZKVI dossier inputs | 999990007 | 2020-01-01   | 2022-01-01  | 12345678   | Persoon dient minstens 12 jaar oud te zijn                                                |
| Birthyear invalid when in future             | ZKVI dossier inputs | 999990007 | 2038-01-01   | 2022-01-01  | 12345678   | Deze datum kan niet in de toekomst plaatsvinden en moet een geldige datum zijn dd-mm-yyyy |

| Vaccine date invalid when < manufacture date | ZKVI dossier inputs | 999990007 | 2000-01-01   | 2015-01-01  | 12345678   | De toedieningsdatum kan niet vroeger zijn dan vaccinaties werden geïntroduceerd           |
# | Vaccine date invalid when < birthday         | ZKVI dossier inputs | 999990007 | 2000-01-01   | 1999-01-01  | 12345678   | De toedieningsdatum kan niet vroeger zijn dan het geboortejaar                            |
| AGB code invalid when length < 8             | ZKVI dossier inputs | 999990007 | 2000-01-01   | 2022-01-01  | 1234567    | Voer minimaal 8 tekens in                                                                 |
| AGB code invalid when length > 8             | ZKVI dossier inputs | 999990007 | 2000-01-01   | 2022-01-01  | 123456789  | Voer maximaal 8 tekens in                                                                 |

| Vaccination invalid when dossier id invalid  | ZKVI vaccination inputs | 123456 | Dossier id is niet geldig |

| Vaccinations csv invalid BSN                 | Register invalid vaccination batch | invalid_bsn.csv                 | Dit is een verplicht veld;Voer een geldig BSN in;Voer een numerieke waarde in |
| Vaccinations csv invalid dossier             | Register invalid vaccination batch | invalid_dossier.csv             | Voer een numerieke waarde in |
# | Vaccinations csv invalid name                | Register invalid vaccination batch | invalid_name.csv                | ${EMPTY} |  # Willen we wel een validatie op achternaam? Zo ja welke validatie regels stellen we hiervoor in?
| Vaccinations csv invalid birth date          | Register invalid vaccination batch | invalid_birth_date.csv          | Voer een geldig geboortejaar in, in de vorm JJJJ;Deze datum kan niet in de toekomst plaatsvinden en moet een geldige datum zijn dd-mm-yyyy;De toedieningsdatum kan niet vroeger zijn dan het geboortejaar    |
| Vaccinations csv invalid vacc date           | Register invalid vaccination batch | invalid_vacc_date.csv           | Voer een geldige datum in, in de vorm JJJJ-MM-DD of DD-MM-JJJJ;De datum van de vaccinatie is voor de begindatum van dit vaccin.;De toedieningsdatum kan niet in de toekomst plaatsvinden;De toedieningsdatum kan niet vroeger zijn dan het geboortejaar |
| Vaccinations csv invalid lot number          | Register invalid vaccination batch | invalid_lot_nr.csv              | Dit is een verplicht veld;Dit batchnummer bestaat niet voor dit vaccin |
| Vaccinations csv invalid location            | Register invalid vaccination batch | invalid_location.csv            | ${EMPTY} |  # Geen errors, eerst bug oplossen?
| Vaccinations csv invalid vacc name           | Register invalid vaccination batch | invalid_vacc_name.csv           | Dit batchnummer bestaat niet voor dit vaccin |
| Vaccinations csv invalid vacc number         | Register invalid vaccination batch | invalid_vacc_number.csv         | vaccination_number moet tussen de 0 en 7 liggen
| Vaccinations csv invalid vacc booster        | Register invalid vaccination batch | invalid_vacc_booster.csv        | vaccination_booster moet tussen de 1 en 3 liggen
| Vaccinations csv invalid agb code            | Register invalid vaccination batch | invalid_agb_code.csv            | Voer minimaal 8 tekens in;Voer maximaal 8 tekens in |
| Vaccinations csv invalid physician           | Register invalid vaccination batch | invalid_physician.csv           | Dit is een verplicht veld;Voer minimaal 8 tekens in;Voer maximaal 8 tekens in |
| Vaccinations csv invalid selection criterion | Register invalid vaccination batch | invalid_selection_criterion.csv | Kies één van de voorgeschreven waarden: 1,2,3 |
| Vaccinations csv invalid rivm opt in         | Register invalid vaccination batch | invalid_rivm_opt_in.csv         | Kies één van de voorgeschreven waarden: 0,1 |
| Vaccinations csv invalid doctor opt in       | Register invalid vaccination batch | invalid_doctor_opt_in.csv       | Kies één van de voorgeschreven waarden: 0,1 |
