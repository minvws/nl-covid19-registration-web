# Branie aka harrie-3

![Code Coverage php](https://stinkiewinkie.nl/badges/branie_php_code_coverage.svg)
![Code Coverage node](https://stinkiewinkie.nl/badges/branie_node_code_coverage.svg)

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
```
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
```
make test
```

For more specific testing, see [our testing docs](docs/testing.md).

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

Install Yarn:

```
npm install yarn
```

Install packages:

```
yarn install
```

Use the `OBFUSCATE` env var to enable JS [obfuscation](https://github.com/javascript-obfuscator/javascript-obfuscator). E.g.:

```
OBFUSCATE=true yarn build
```

To automatically build Javascript & CSS (Hot reload / watcher for file changes) run this: 

```
yarn build:js --watch
yarn build:css --verbose --watch
```

# Displaying the "rijkslogo" on staging
If - for screenshot purposes for instance - you need to display the rijkslogo instead of the 
branie logo in staging, you can click on the logo so it will change into the correct logo.

# Cypress E2E tests
brba uses cypress to run end-to-end tests. In order to run, you first need to make sure you have a valid `cypress.json` configuration file. You can 
use the `cypress.json.dist` as a template.

Make sure the base url is correct, and add the credentials to an admin users on the test system. If you are testing on a clean database, make sure 
you create a user first with the `php artisan admin:create` command.

Afterwards, you can run cypress through:
    
    yarn cypress run
    
Next, you can generate a HTML report:

    yarn report:generate

or, you can open cypress GUI:

    yarn run cypress open
    
Note that this needs a working X-server environment. For WSL users, please see [this blog](https://dev.to/nickymeuleman/using-graphical-user-interfaces-like-cypress-in-wsl2-249j) for more information

## Running tests in parallel
It's currently not possible to run tests in parallel.

## Video and screenshots
Cypress automatically generates video and screenshots from the given tests. These can be found in `./cypress/videos` and `./cypress/screenshots` directories.
