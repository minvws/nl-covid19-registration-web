<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Support\Facades\File;
use SodiumException;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;

/**
 * Class TestCase.
 *
 * @package Tests
 * @author annejan@noprotocol.nl
 */
abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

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

    private function createCertificates(): void
    {
        $certsDir = 'temp/certificates';
        $certsStorage = storage_path($certsDir);
        if (!File::isDirectory($certsStorage)) {
            File::makeDirectory($certsStorage, 0777, true);
        }

        $certificates = ['ontvanger', 'hsm', 'yubi'];
        foreach ($certificates as $index => $certificate) {
            $file = storage_path($certsDir) . '/' . $certificate;
            if (File::exists($file . '.pem')) {
                continue;
            }

            $this->createCertificate($file, $index);
        }
    }

    private function createCertificate(string $file, int $signature): void
    {
        $req_key = openssl_pkey_new();
        openssl_pkey_export_to_file($req_key, $file . '.key');

        $dn = array(
            "commonName" => "Ontvanger"
        );
        $req_csr = openssl_csr_new($dn, $req_key);
        $req_cert = openssl_csr_sign($req_csr, null, $req_key, 365, null, $signature);

        openssl_x509_export($req_cert, $certout);
        file_put_contents($file . '.pem', $certout);
    }
}
