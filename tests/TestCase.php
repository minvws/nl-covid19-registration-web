<?php

declare(strict_types=1);

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use SodiumException;
use Tests\traits\CertificateHelper;

/**
 * Class TestCase.
 *
 * @package Tests
 * @author annejan@noprotocol.nl
 */
abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use CertificateHelper;

    protected function setUp(): void
    {
        parent::setUp();
        // Forcing refresh database to work properly for every method
        // See: vendor\laravel\framework\src\Illuminate\Foundation\Testing\RefreshDatabase.php
        // Looks like it's only refreshing the database once at the beginning of the test suite
        RefreshDatabaseState::$migrated = false;

        $this->createCertificates();
    }

    /**
     * @param array $attributes
     * @return User
     */
    protected function setupUser($attributes = []): User
    {
        /** @var User $user */
        $user = User::factory()->create($attributes);
        $this->be($user);
        return $user;
    }

    /**
     * Decrypt data encrypted by App\Models\Traits\Encrypted
     *
     * @param string $value
     * @return false|string
     * @throws SodiumException
     */
    protected function decrypt(string $value)
    {
        $decoded = json_decode(base64_decode($value));
        $plain = sodium_crypto_secretbox_open(
            sodium_hex2bin($decoded->value),
            sodium_hex2bin($decoded->nonce),
            config('crypto.local_key')
        );
        sodium_memzero($value);
        return $plain;
    }
}
