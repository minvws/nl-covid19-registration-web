<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * Class smimeService
 *
 * Author jthijssen@noxlogic.nl
 */
class SmimeService
{
    /** @var string */
    protected $cert;

    /**
     * Smime Service constructor.
     * @param string $cert
     */
    public function __construct(string $cert)
    {
        $this->cert = $cert;
    }

    /**
     * This will encrypt the the value into a S/MIME package
     *
     * @param string $value
     * @return string
     * @throws \RuntimeException
     */
    public function encrypt($value) {
        $descriptor_spec = [
            ["pipe", "r"],
            ["pipe", "w"],
            ["pipe", "w"],
        ];
        $cmd = 'openssl cms -stream -encrypt -aes-256-cbc -outform PEM '.$this->cert;

        $process = proc_open($cmd, $descriptor_spec, $pipes);
        if (!is_resource($process)) {
            throw new \RuntimeException('Cryptographic Message Syntax Encryption error!');
        }

        fwrite($pipes[0], $value);
        fclose($pipes[0]);
        $encryptedValue = (string)stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        if (proc_close($process) !== 0) {
            throw new \RuntimeException((string)$error);
        }

        if (!empty($error)) {
            Log::error($error);
        }

        return $encryptedValue;
    }
}
