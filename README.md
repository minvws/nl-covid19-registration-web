# Branie aka harrie-3

Use: Registering vaccinations and adding registrants.

Specific documentation (might be in Dutch):
* [Project requirements](docs/REQUIREMENTS.md)
* [Design Samenhang](docs/Design%20Samenhang.pdf) pdf
* [Implementation](docs/Implementation.md)
* [Cryptography](docs/Crypto.md)
* [Notifications](docs/Notifications.md)
* [Input validation](docs/Input%20validation.md)

Based on Laravel 8

## Requirements

* PHP >= 7.3
  * pgsql driver
  * ext-fileinfo
  * ext-mbstring
  * ext-sodium
  * ext-xml
* Node.js >= 10
* Yarn >= 1

## Client requirements

Browser|oldest<br>maintained|WASM|es6 |target  |test on
-------|:------------------:|:--:|:--:|:------:|:----:
Edge   | 40                 | 16 | 15 | **18**<sup>[1](#footnote1)</sup><sup>[2](#footnote2)</sup> | **44**<sup>[3](#footnote3)</sup>
Firefox| 78.7               | 52 | 54<sup>[4](#footnote4)</sup> | **52** <s>ESR</s><sup>[5](#footnote5)</sup> | 52
Chrome | 87                 | 57 | 51 | **57** | 57
Safari | 14.0.2             | 11 | 10 | **11** | ?
Safari iOS | 14.0           | 11 | 10 | **11** | 11

<details>
<summary>Footnotes</summary>
<a name="footnote1">1</a>: Edge 18 lacks `TextDecoder` support, but libsodium-wrapper uses a fallback if unavailable.<br>
<a name="footnote2">2</a>: Edge 16 lacks `FormData.entries` support.<br>
<a name="footnote3">3</a>: Older versions of Edge are not officially available to install.<br>
<a name="footnote4">4</a>: Firefox 52 has partial support according to [caniuse](https://caniuse.com/es6).<br>
<a name="footnote5">5</a>: Firefox 52 **ESR** does not have WASM enabled by default.<br>
</details>

## Installation

```bash
composer install
cp .env.example .env
# change DB credentials, add a LOCAL_KEY, etc
php artisan key:generate
php artisan migrate
yarn
yarn build
```

To generate a LOCAL_KEY:
```bash
php -r 'echo base64_encode(random_bytes(32));'
```

### PostgreSQL hardening

Make `vaccinations` a write-only table.
```postgresql
REVOKE ALL ON TABLE vaccinations FROM user_name;
GRANT INSERT ON TABLE vaccinations TO user_name;
```

## Running locally

Generate the required keys:
```bash
mkdir -p env
openssl req -new -x509 -subj /CN=Ontvanger -keyout env/ontvanger.key -out env/ontvanger.pem -nodes
php -r '$keypair = sodium_crypto_box_keypair(); file_put_contents("env/ec.pub", base64_encode(sodium_crypto_box_publickey($keypair))); file_put_contents("env/ec.priv", base64_encode(sodium_crypto_box_secretkey($keypair))); '
```

Generate a random 32-byte base64 string:
```bash
openssl rand -base64 32
```

Edit your `.env`:
```
PUBKEY_CLIENT="{{contents of env/ec.pub}}"
LOCAL_KEY="{{the random 32-byte you generated earlier}}"
CERTIFICATE_RECIPIENT="{{/absolute/path/to/harrie-3}}/env/ontvanger.pem"
```

Create a test user:
```bash
php artisan admin:create <email> <name> <password>
```

This prints an `otpauth://` URL. Either use a QR-code generator to create an
image you can scan using Google Authenticator:

```bash
pip install qrcode
qr "otpauth://<url>"
```

...or, if your 2FA app of choice supports it (e.g. Authy), copy the `secret` from
the URL and use it to manually add the account.

And finally... run the project!
```bash
php artisan serve
```

## Testing

### Static Analysis

Basic static analysis:

```bash
vendor/bin/phpstan anaylyse
```

Note this is also done as a pre-commit hook.

More advanced analysis:

```bash
vendor/bin/psalm
```

Note: This needs the `_ide_helper.php` file.

```bash
php artisan ide-helper:generate
```

### Unit testing

Please create a separate `.env.testing` for testing.

Run all the tests:

```bash
vendor/bin/pest
```

Run a test suite (for a list of available suites, see `/phpunit.xml`)

```bash
vendor/bin/pest --testsuite <suite_name>
```

Run a specific test file

```bash
vendor/bin/pest tests/<optional_folders>/TestFileName
```

Run a specific test case

```bash
vendor/bin/pest --filter <test_case_name>
```

Generate code coverage as HTML

```bash
vendor/bin/pest --coverage-html docs/coverage
```

This will create the code coverage docs in `docs/coverage/index.html`

Note: It's always smart to clear caches before testing

```bash
php artisan route:clear && php artisan config:clear
```

# TLS connectivity between harrie-3 and postgres
    
Add the following to your .env:

    DB_SSLMODE=verify-full
    DB_SSLROOTCERT=/var/www/html/postgres_ca.crt
    DB_SSLCERT=/var/www/html/postgres-harrie3.crt
    DB_SSLKEY=/var/www/html/postgres-harrie3.key

postgres_ca.crt is the CA certificate from the postgres server.
postgres-harrie3.* are the key and certificate that is created by the ca certificate.

When using harrie0 for local development, you can copy these files from the /ssl directory from that repository.
Note that the key file permissions must be 0600 and readable for www-data (33).

To do this, try the following:

    sudo chmod 600 postgres-harrie3.key
    sudo chown 33 postgres-harrie3.key

## JavaScript build options

Use the `OBFUSCATE` env var to enable JS [obfuscation](https://github.com/javascript-obfuscator/javascript-obfuscator). E.g.:

```
OBFUSCATE=true yarn build
```
