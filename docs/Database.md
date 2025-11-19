# Data model

![data model](datamodel.svg)

## Users

### Branie (Harrie-3)

```postgresql
GRANT select, insert, update, delete on sessions to branie;
GRANT select, insert, update, delete on users to branie;
GRANT select, update on user_notifications to branie;
GRANT insert on vaccinations to branie;
```

### Bananie (Harrie-4)

```postgresql
GRANT select, insert, update, delete on sessions to branie;
GRANT select, insert, update, delete on users to branie;
GRANT select, insert, update, delete on user_notifications to branie;
GRANT select, update, delete on vaccinations to branie;
```
