<?php

declare(strict_types=1);

namespace Tests\traits;

use Illuminate\Support\Facades\Config;
use OpenSSLAsymmetricKey;
use OpenSSLCertificate;
use OpenSSLCertificateSigningRequest;
use RuntimeException;

trait CertificateHelper
{
    /**
     * @var array<string, array{cert: resource, key: resource}>
     */
    protected array $certificateRecipients = [];

    /**
     * @return array{cert: resource, key: resource}
     */
    protected function createCertificateResource(string $commonName, int $serial): array
    {
        [$certificate, $privateKey] = $this->generatePrivateKeyAndCertificate($commonName, $serial);

        openssl_pkey_export($privateKey, $privateKeyOutput);
        openssl_x509_export($certificate, $certificateOutput);

        $keyFile = tmpfile();
        fwrite($keyFile, $privateKeyOutput);

        $certFile = tmpfile();
        fwrite($certFile, $certificateOutput);

        return [
            'cert' => $certFile,
            'key' => $keyFile,
        ];
    }

    /**
     * @param string $commonName
     * @return array{0: OpenSSLCertificate, 1: OpenSSLAsymmetricKey}
     */
    protected function generatePrivateKeyAndCertificate(string $commonName, int $serial): array
    {
        // Generate private key with low private key bits to speed up tests
        $privateKey = openssl_pkey_new(['private_key_bits' => 512]);
        if (!$privateKey instanceof OpenSSLAsymmetricKey) {
            throw new RuntimeException("Could not generate private key");
        }

        $dn = array(
            "commonName" => $commonName,
        );
        $csr = openssl_csr_new($dn, $privateKey);
        if (!$csr instanceof OpenSSLCertificateSigningRequest) {
            throw new RuntimeException("Could not generate certificate signing request");
        }

        $certificate = openssl_csr_sign($csr, null, $privateKey, 365, [], $serial);
        if (!$certificate instanceof OpenSSLCertificate) {
            throw new RuntimeException("Could not generate certificate");
        }

        return [
            $certificate,
            $privateKey,
        ];
    }

    protected function teardownCertificateRecipients(): void
    {
        foreach ($this->certificateRecipients as $recipient) {
            fclose($recipient['cert']);
            fclose($recipient['key']);
        }
    }

    protected function createCertificateRecipients(): void
    {
        $this->certificateRecipients['hsm'] = $this->createCertificateResource('hsm', 0);
        $this->certificateRecipients['yubi'] = $this->createCertificateResource('yubi', 1);

        $path = [];
        foreach ($this->certificateRecipients as $recipient) {
            $path[] = stream_get_meta_data($recipient['cert'])['uri'];
        }

        Config::set('crypto.certificates_recipients', $path);
    }

    protected function getCertificatePath(string $name): ?string
    {
        $certificate = $this->certificateRecipients[$name] ?? null;
        if (!is_array($certificate)) {
            return null;
        }

        return stream_get_meta_data($certificate['cert'])['uri'];
    }

    protected function getCertificateKeyPath(string $name): ?string
    {
        $certificate = $this->certificateRecipients[$name] ?? null;
        if (!is_array($certificate)) {
            return null;
        }

        return stream_get_meta_data($certificate['key'])['uri'];
    }
}
