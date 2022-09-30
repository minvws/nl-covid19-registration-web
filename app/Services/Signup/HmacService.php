<?php

declare(strict_types=1);

namespace App\Services\Signup;

/**
 * Class HmacService
 * @package App\Services\Signup
 * @author jthijssen@noxlogic.nl
 */
class HmacService
{
    /**
     * HmacService constructor.
     *
     * @param string $hmac_key
     */
    public function __construct(
        protected string $hmac_key,
    ) {
    }

    /**
     * @param string $data
     * @return string
     */
    public function generateHmac(string $data): string
    {
        return hash_hmac("sha256", $data, $this->hmac_key);
    }

    /**
     * @param string $data
     * @param string $hmac
     * @return bool
     */
    public function verifyHmac(string $data, string $hmac): bool
    {
        return hash_equals($this->generateHmac($data), $hmac);
    }
}
