# Input validation

User input via the "register vaccination" form and via the CSV import feature is normalized, validated and sanitized before being encrypted and submitted to harrie-4.

## Validation rules

Field|Rules|Required
--|--|--
`type`|`bsn`, `zorgnummer` or `no-opt-in`|Yes
`bsn`|[Valid BSN](https://nl.wikipedia.org/wiki/Burgerservicenummer#11-proef) (8 or 9 digits, 11 proof)|Only if `type` is `bsn`
`zorgnummer`|None|Only if `type` is `zorgnummer`
`surname`|None|Only if `type` is `bsn` or `zorgnummer`
`date_of_birth`|`YYYY` or `YYYY-MM-DD`|Required if `type` is `bsn` or `zorgnummer`<br>When `type` is `no-opt-in` only `YYYY` is allowed
`date_of_vaccination`|`YYYY-MM-DD`|Yes
`lot_number`|None|Yes
`location`|None|Yes
`vaccination_number`|`1`, `2` or `3`|Yes
`vaccination_number_3_booster`|`1`|No
`selection_criterion`|`1`, `2` or `3`|No
`note`|None|No

## Normalization

Some transformations are applied to the user input **before** validation, so that minor errors can be corrected without having to consider them validation errors. These corrections range from simply trimming whitespace to actual "translations".

Field|Rules
--|--
`type`|- trim<br>- lowercase<br>- ensure correct hyphenation (e.g. `no optin` -> `no-opt-in`)<br>- `ZNR` -> `zorgnummer`<br>- `OPTOUT` -> `no-opt-in`
`bsn`|trim, remove group spacing (e.g. from `000 000 012`)
`date_of_birth`<br>`date_of_vaccination`|- trim<br>- ensure correct separators (e.g. `2021/01/07` -> `2021-01-07`)<br>- ensure zero-padding (e.g. `2021-1-7` -> `2021-01-01`)
`selection_criterion`|- trim<br>- lowercase<br>- `medisch` -> `1`<br>- `beroeps` -> `2`<br>- `leeftijd` -> `3`<br>- `LEEG` ->

## Sanitation

Before encrypting and submitting the data, any optional data that should not have been entered is removed:

- When `type` is `bsn`, the `zorgnummer` field is cleared
- When `type` is `zorgnummer`, the `bsn` field is cleared
- When `type` is `no-opt-in`, the `bsn`, `zorgnummer` and `surname` fields are all cleared
