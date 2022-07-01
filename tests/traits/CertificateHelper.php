<?php

declare(strict_types=1);

namespace Tests\traits;

use Illuminate\Support\Facades\File;

trait CertificateHelper
{
    public function createCertificates(): void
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
