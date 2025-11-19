# Signing events

## Logging - login

The login event is used in the following ways.

### Successful login

This event will occur when the user is successfully authenticated by credentials (after 2fa).
This event will be triggered once.

The `user_has_inactive_admin` field can be true or false.
The admin who created the user needs to be active.
If not then the field will be false.

```php
$this->logService->log(new UserLoginLogEvent(
    actor: $user,
    data: [
        'user_id' => $user->id,
        'user_is_admin' => $user->is_admin,
        'user_has_inactive_admin' => !$user->hasActiveAdmin(),
        'user_email' => $user->email,
    ],
    failed: false,
    source: config('app.name')
));
```

<details>
  <summary>Rabbit Logger - Raw json published to Rabbit MQ</summary>

```json
{
    "routing_key": "brba.acc.user_login",
    "event_code": "091111",
    "action_code": "E",
    "timestamp": 1659533935,
    "result": 1,
    "source": "brba.acc",
    "user": {
        "user_id": 1058,
        "uzi_number": "",
        "organisation_id": "",
        "created_by": 22,
        "roles": [],
        "ip": "185.92.69.189"
    },
    "object": {
        "user_id": 1058,
        "user_is_admin": true,
        "user_has_inactive_admin": false,
        "user_email": "user@example.nl"
    }
}
```

</details>

<details>
  <summary>DB Logger - json representation of the database row</summary>

This is the visual representation of what is logged for this event. The `request` field is always stored encrypted, but
for representational purpose the content after decryption is shown here. You can read about
this [here](<https://github.com/minvws/nl-covid19-coronacheck-hkvi-web/blob/main/docs/logging/start.md#Database> Logger).

```json
{
    "email": "user@example.com",
    "request": {
        "user_id": 1058,
        "user_is_admin": true,
        "user_email": "user@example.nl",
        "source": "BRBA"
    },
    "event_code": "091111",
    "action_code": "E",
    "allowed_admin_view": false,
    "failed": false,
    "created_at": "2016-11-14 12:19:49"
}
```

</details>

<details>
  <summary>Syslog Logger</summary>

This is the visual representation of what is logged for this event. The logged data could optionally be encrypted but
will always base64 encoded. You can read about this [here](<https://github.com/minvws/nl-covid19-coronacheck-hkvi-web/blob/main/docs/logging/start.md#Syslog> Logger).

```txt
AuditLog: {
    "user_id": 1058,
    "request": {
        "user_id": 1058,
        "user_is_admin": true,
        "user_email": "user@example.nl",
        "source": "BRBA"
    },
    "created_at": "2016-11-14 12:19:49",
    "event_code": "091111",
    "action_code": "E",
    "allowed_admin_view": false,
    "failed": false,
    "failed_reason": null,
    "email": "user@example.com"
}
```

</details>

#### Successful login but account not active and cannot use the application

User can login to the application, after login the user see's the application, but only the menu and an access denied
message.
Before this, the [successful login](#successful-login) event will be triggered.
This event will trigger on every page visit.

```php
$this->logService->log(new UserLoginLogEvent(
    actor: $user,
    data: [
        'user_id' => $user->id,
        'user_is_admin' => $user->is_admin,
        'user_email' => $user->email,
    ],
    failed: true,
    source: config('app.name'),
    failedReason: "inactive",
));
```

<details>
  <summary>Raw json published to Rabbit MQ</summary>

  ```json
{
    "routing_key": "brba.acc.user_login",
    "event_code": "091111",
    "action_code": "E",
    "timestamp": 1659533935,
    "result": 0,
    "failed_reason": "inactive",
    "source": "brba.acc",
    "user": {
        "user_id": 1058,
        "uzi_number": "",
        "organisation_id": "",
        "created_by": 22,
        "roles": [],
        "ip": "185.92.69.189"
    },
    "object": {
        "user_id": 1058,
        "user_is_admin": true,
        "user_email": "user@example.nl"
    }
}
  ```

</details>

<details>
  <summary>DB Logger - json representation of the database row</summary>

This is the visual representation of what is logged for this event. The `request` field is always stored encrypted, but
for representational purpose the content after decryption is shown here. You can read about
this [here](<https://github.com/minvws/nl-covid19-coronacheck-hkvi-web/blob/main/docs/logging/start.md#Database> Logger).

```json
{
    "email": "user@example.com",
    "request": {
        "user_id": 1058,
        "user_is_admin": true,
        "user_email": "user@example.nl",
        "source": "BRBA"
    },
    "event_code": "091111",
    "action_code": "E",
    "allowed_admin_view": false,
    "failed": true,
    "failed_reason": "inactive",
    "created_at": "2016-11-14 12:19:49"
}
```

</details>

<details>
  <summary>Syslog Logger</summary>

This is the visual representation of what is logged for this event. The logged data could optionally be encrypted but
will always base64 encoded. You can read about this [here](<https://github.com/minvws/nl-covid19-coronacheck-hkvi-web/blob/main/docs/logging/start.md#Syslog> Logger).

```txt
AuditLog: {
    "user_id": 1058,
    "request": {
        "user_id": 1058,
        "user_is_admin": true,
        "user_email": "user@example.nl",
        "source": "BRBA"
    },
    "created_at": "2016-11-14 12:19:49",
    "event_code": "091111",
    "action_code": "E",
    "allowed_admin_view": false,
    "failed": true,
    "failed_reason": "inactive",
    "email": "user@example.com"
}
```

</details>

### Failed login

#### Account not known

This event will occur once on signin.

```php
$this->logService->log(new UserLoginLogEvent(
    actor: null,
    data: [
        'user_id' => null,
        'user_is_admin' => null,
        'user_email' => $event->credentials['email'],
        'partial_password_hash' => substr(hash("sha256", $event->credentials['password']), 0, 16),
    ],
    failed: true,
    source: config('app.name'),
    failedReason: 'invalid_email',
));
```

<details>
  <summary>Raw json published to Rabbit MQ</summary>

  ```json
{
    "routing_key": "hkvi.acc.user_login",
    "event_code": "091111",
    "action_code": "E",
    "timestamp": 1659533935,
    "result": 0,
    "failed_reason": "invalid_email",
    "source": "hkvi.acc",
    "user": {
        "user_id": "",
        "uzi_number": "",
        "organisation_id": "",
        "created_by": "",
        "roles": [],
        "ip": "127.0.0.1"
    },
    "object": {
        "user_id": null,
        "user_is_admin": null,
        "user_email": "user@example.com",
        "partial_password_hash": "b52ASfNuMr8WSRjV"
    }
}
  ```

</details>

<details>
  <summary>DB Logger - json representation of the database row</summary>

This is the visual representation of what is logged for this event. The `request` field is always stored encrypted, but
for representational purpose the content after decryption is shown here. You can read about
this [here](<https://github.com/minvws/nl-covid19-coronacheck-hkvi-web/blob/main/docs/logging/start.md#Database> Logger).

```json
{
    "email": "user@example.com",
    "request": {
        "user_id": null,
        "user_is_admin": null,
        "user_email": "user@example.com",
        "partial_password_hash": "b52ASfNuMr8WSRjV",
        "source": "BRBA"
    },
    "event_code": "091111",
    "action_code": "E",
    "allowed_admin_view": false,
    "failed": true,
    "failed_reason": "invalid_email",
    "created_at": "2016-11-14 12:19:49"
}
```

</details>

<details>
  <summary>Syslog Logger</summary>

This is the visual representation of what is logged for this event. The logged data could optionally be encrypted but
will always base64 encoded. You can read about this [here](<https://github.com/minvws/nl-covid19-coronacheck-hkvi-web/blob/main/docs/logging/start.md#Syslog> Logger).

```txt
AuditLog: {
    "user_id": 1058,
    "request": {
        "user_id": null,
        "user_is_admin": null,
        "user_email": "user@example.com",
        "partial_password_hash": "b52ASfNuMr8WSRjV",
        "source": "BRBA"
    },
    "created_at": "2016-11-14 12:19:49",
    "event_code": "091111",
    "action_code": "E",
    "allowed_admin_view": false,
    "failed": true,
    "failed_reason": "invalid_email",
    "email": "user@example.com"
}
```

</details>

#### Password invalid

This event will occur once on signin.

```php
$this->logService->log(new UserLoginLogEvent(
    actor: null,
    data: [
        'user_id' => $user->id,
        'user_roles' => $user->roles,
        'user_email' => $user->email,
        'partial_password_hash' => substr(hash("sha256", $event->credentials['password']), 0, 16),
    ],
    failed: true,
    source: config('app.name'),
    failedReason: 'invalid_password',
));
```

<details>
  <summary>Raw json published to Rabbit MQ</summary>

  ```json
{
    "routing_key": "brba.acc.user_login",
    "event_code": "091111",
    "action_code": "E",
    "timestamp": 1659533935,
    "result": 0,
    "failed_reason": "invalid_password",
    "source": "brba.acc",
    "user": {
        "user_id": 1058,
        "uzi_number": "",
        "organisation_id": "",
        "created_by": 22,
        "roles": [],
        "ip": "127.0.0.1"
    },
    "object": {
        "user_id": 1058,
        "user_is_admin": true,
        "user_email": "user@example.com",
        "partial_password_hash": "b52ASfNuMr8WSRjV"
    }
}
  ```

</details>

<details>
  <summary>DB Logger - json representation of the database row</summary>

This is the visual representation of what is logged for this event. The `request` field is always stored encrypted, but
for representational purpose the content after decryption is shown here. You can read about
this [here](<https://github.com/minvws/nl-covid19-coronacheck-hkvi-web/blob/main/docs/logging/start.md#Database> Logger).

```json
{
    "email": "user@example.com",
    "request": {
        "user_id": 1058,
        "user_is_admin": true,
        "user_email": "user@example.com",
        "partial_password_hash": "b52ASfNuMr8WSRjV",
        "source": "BRBA"
    },
    "event_code": "091111",
    "action_code": "E",
    "allowed_admin_view": false,
    "failed": true,
    "failed_reason": "invalid_password",
    "created_at": "2016-11-14 12:19:49"
}
```

</details>

<details>
  <summary>Syslog Logger</summary>

This is the visual representation of what is logged for this event. The logged data could optionally be encrypted but
will always base64 encoded. You can read about this [here](<https://github.com/minvws/nl-covid19-coronacheck-hkvi-web/blob/main/docs/logging/start.md#Syslog> Logger).

```txt
AuditLog: {
    "user_id": 1058,
    "request": {
        "user_id": 1058,
        "user_is_admin": true,
        "user_email": "user@example.com",
        "partial_password_hash": "b52ASfNuMr8WSRjV",
        "source": "BRBA"
    },
    "created_at": "2016-11-14 12:19:49",
    "event_code": "091111",
    "action_code": "E",
    "allowed_admin_view": false,
    "failed": true,
    "failed_reason": "invalid_password",
    "email": "user@example.com"
}
```

</details>
