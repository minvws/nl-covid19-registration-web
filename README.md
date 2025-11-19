# BRBA - Registration Web Application

**A Laravel-based web application for registering vaccinations and managing registrants.**

Specific documentation (might be in Dutch):

* [Project requirements](docs/REQUIREMENTS.md)
* [Design Samenhang](docs/Design%20Samenhang.pdf) pdf
* [Implementation](docs/Implementation.md)
* [Cryptography](docs/Crypto.md)
* [Notifications](docs/Notifications.md)
* [Input validation](docs/Input%20validation.md)

## Requirements

* PHP >= 8.2
  * pgsql driver
  * ext-fileinfo
  * ext-mbstring
  * ext-sodium
  * ext-xml
  * Laravel 8 or higher
* Node.js >= 16
* OpenSSL >= 1.1 OR LibreSSL >= 3.3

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
make install-dev
```

This creates an admin user `jane.doe@example.com` with password `123456`.

It also prints an `otpauth://` URL. Either use a QR-code generator to create an image you can scan using
Google Authenticator or, if your 2FA app of choice supports it (e.g. Authy), copy the `secret` from the URL and
use it to manually add the account.

### Run locally

```bash
make start-dev      # Installs dependencies and serves the application
make serve-dev      # Only serves the application.
```

### PostgreSQL hardening

Make `vaccinations` a write-only table.

```postgresql
REVOKE ALL ON TABLE vaccinations FROM user_name;
GRANT INSERT ON TABLE vaccinations TO user_name;
```

## Testing

To run static analysis and tests:

```bash
make test
```

For more specific testing, see [our testing docs](docs/testing.md).

## TLS connectivity between nl-covid19-registration-web and postgres

Add the following to your .env:

```text
    DB_SSLMODE=verify-full
    DB_SSLROOTCERT=/var/www/html/postgres_ca.crt
    DB_SSLCERT=/var/www/html/postgres-harrie3.crt
    DB_SSLKEY=/var/www/html/postgres-harrie3.key
```

postgres_ca.crt is the CA certificate from the postgres server.
postgres-harrie3.* are the key and certificate that is created by the ca certificate.

When using nl-covid19-registration-stack for local development, you can copy these files from the /ssl directory from that repository.
Note that the key file permissions must be 0600 and readable for www-data (33).

To do this, try the following:

```text
    sudo chmod 600 postgres-harrie3.key
    sudo chown 33 postgres-harrie3.key
```

## JavaScript build options

Install packages:

```bash
npm install
```

To automatically build Javascript & CSS (Hot reload / watcher for file changes) run this:

```bash
npm run build:js --watch
npm run build:css --verbose --watch
```

## Displaying the "rijkslogo" on staging

If - for screenshot purposes for instance - you need to display the rijkslogo instead of the
branie logo in staging, you can click on the logo so it will change into the correct logo.

## Running tests in parallel

It's currently not possible to run tests in parallel.

## Running Robot Framework frontend tests

### Test types

The Robot Framework tests are mainly frontend (browser) tests, but are also used to:

* Call API endpoints and assert the response
* Query Postgres databases and assert values (rows/columns)
* Read pdf's (convert to text) and assert values
* Read QR codes
* Unzip files
* Read .cvs files (for example as test input data)

The tests are devided in 2 types, CI and E2E.

**CI tests**
Are used to build the frontend code, connect to a local PostgreSQL database and run the frontend functionality in a isolated state (de backend dependencies). The CI tests run on with every pull request and are mandatory for merging.

**E2E tests**
Are used to run on acceptance environment and thus use the "real" backends and databases. There tests can only be run manually from git Github actions.

### Prerequisites

* Python >3, <3.9
* Build the FE code:
  * `composer install` for installing php dependencies
  * `npm run build` for building the frontend code
* `php artisan serve` for running the frontend on `http://localhost:8000`
* Install postgreSQL, visit: `https://www.postgresql.org/download/`
* Add database to your local postgreSQL (see .env for database name)

### Installation of the Robot Framework

What we are installing:

* Robot Framework
* Robot Framework Browser (for browser automation)
* Robot Framework Archive (for unpacking .zips)
* Robot Framework DebugLibrary (for pausing tests in between steps)
* Robot Framework OTP (for handling 2FA codes)
* Robot Framework PDF (for reading text from .pdfs)
* qrcode (python library for reading QR code images)

To install the Robot Framework dependencies, first run:
`make install-rf`

### Run tests local

Start the tests locally:
Use `make test-rf` to run all tests (headless).
Use `make test-rf/<tag>` to run only tests with given tag (headless).
Use `make test-rf-head` to run only tests with given tag (with browser open for debugging).

In the pipeline we use: `make test-rf/ci` to run all tests tagged `ci`.

### Run tests against acceptance environments

Prerequisites:
Add 3 environment variables for every application to run the tests on acceptance environment (use your own credentials). For example:
**BRBA**

* USERNAME_BRBA
* PASSWORD_BRBA
* OTP_SECRET_BRBA

To run the E2E tests on acceptance environment, use: `make test-rf/E2E`.

### BSN mock service

Instead of connecting to the monster service, you can use the mock bsn lookup service on local development.

* Set `BSN_MOCK` to `true`,
* Create a ed25519 keypair and add the public key to `ZKVI_PUBKEY_CLIENT` in your `.env` file (base64 encoded).
* Set the private key in `BSN_MOCK_PRIVKEY` in your `.env` file (base64 encoded).

During BSN lookup in the /dossier functionality, use the BSN `00000012` or `00000014` to get a positive result.
Any other (valid) BSN will result in a negative result.

## Licensing

The source code of this NL COVID19 Registration WEB Portal is released under the [EUPL license](./LICENSES/EUPL-1.2.txt).
The documentation is released under the [CC0 license](./LICENSES/CC0-1.0.txt).
The EUPL 1.2 and the CC0 do not apply to photos, videos, infographics, fonts or other forms of media.

Please see the [REUSE.toml](./REUSE.toml) file for more details, which follows the [Reuse specfication](https://reuse.software/spec/).
