<?php

declare(strict_types=1);

namespace App\Services\UziPilot;

interface UziPilotJweDecryptInterface
{
    /**
     * @param string $jwe The JWE to decrypt.
     * @return string The decrypted JWE
     */
    public function decrypt(string $jwe): string;
}
