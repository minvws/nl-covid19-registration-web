<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Config;
use SodiumException;
use Tests\CreatesApplication;
use Tests\traits\CertificateHelper;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use RefreshDatabase;
    use CertificateHelper;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setupCrypto();
    }

    protected function tearDown(): void
    {
        $this->teardownCertificateRecipients();

        parent::tearDown();
    }

    /**
     * @param array $attributes
     * @return User
     */
    protected function setupUser(array $attributes = []): User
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
    protected function decrypt(string $value): bool|string
    {
        $decoded = json_decode(base64_decode($value));
        $plain = sodium_crypto_secretbox_open(
            sodium_hex2bin($decoded->value),
            sodium_hex2bin($decoded->nonce),
            config('crypto.database_at_rest_key')
        );
        sodium_memzero($value);
        return $plain;
    }

    protected function setupCrypto(): void
    {
        Config::set('crypto.database_at_rest_key', random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES));

        $keyPair = sodium_crypto_box_keypair();
        $publicKey = base64_encode(sodium_crypto_box_publickey($keyPair));
        $privateKey = base64_encode(sodium_crypto_box_secretkey($keyPair));

        Config::set('crypto.frontend_pubkey', $publicKey);
    }
}
