# Test instructions

## Testing

To run static analysis and tests:

```bash
make test
```

## Testing with sail ( docker containers )

### If you run this project with laravel sail, run all laravel tests with

```bash
make sail-test
```

### For more specific testing, see below

#### Static Analysis

Basic static analysis:

```bash
vendor/bin/phpstan anaylyse
```

#### More advanced analysis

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
