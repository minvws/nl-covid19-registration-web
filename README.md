# Branie aka harrie-3

Use: Registering vaccinations and adding registrants.

Specific documentation (might be in Dutch):
* [Project requirements](docs/REQUIREMENTS.md).
* [Design Samenhang](docs/Design%20Samenhang.pdf) pdf
* [Implementation](docs/Implementation.md) 
* [Cryptography](docs/Crypto.md)
* [Notifications](docs/Notifications.md)

Based on Laravel 8

## Requirements

* PHP >= 7.3 
  * pgsql driver
  * ext-fileinfo
  * ext-mbstring
  * ext-sodium
* Node.js >= 10
* Yarn >= 1

## Client requirements

* Chrome >= 16
* Edge >= 0.11
* Firefox >= 21
* Mobile Safari on iOS >= 8.0 (older versions produce incorrect encryption results)
* Opera >= 15
* Safari >= 6 (older versions produce incorrect encryption results)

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

### PostgreSQL hardening

Make `vaccinations` a write-only table.
```postgresql
REVOKE ALL ON TABLE vaccinations FROM user_name;
GRANT INSERT ON TABLE vaccinations TO user_name;
```

## Running locally

Create a test user (set `is_admin` to taste):
```
php artisan tinker
>>> $provider = new App\Providers\TwoFactorAuthenticationProvider(new App\Providers\Google2FA);
>>> $user = User::create(["email" => "you@example.com", "name" => "Henk de Vries", "password" => bcrypt('Hunter2'), "is_admin" => true]);
>>> $user->forceFill(['onboarded' => true, 'two_factor_secret' => encrypt($provider->generateSecretKey()), 'two_factor_recovery_codes' => null, 'password_updated_at' => now()]);
>>> $user->save();
>>> $user->twoFactorQrCodeUrl();
```

Run it:
```
php artisan serve
```

## Testing

### Static Analysis

Basic static analysis:

`vendor/bin/phpstan anaylyse`

Note this is also done as a pre-commit hook.

More advanced analysis:

`vendor/bin/psalm`

Note: This needs the `_ide_helper.php` file.

`php artisan ide-helper:generate`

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
