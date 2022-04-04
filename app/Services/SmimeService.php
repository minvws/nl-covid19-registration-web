<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

/**
 * Class smimeService
 */
class SmimeService
{
    /** @var array */
    protected $certs;

    /**
     * Smime Service constructor.
     * @param array $certs
     */
    public function __construct(array $certs)
    {
        $this->certs = $certs;
    }

    /**
     * This will encrypt the the value into a S/MIME package
     *
     * @param string $value
     * @return string
     * @throws \RuntimeException
     */
    public function encrypt($value)
    {
        $args = array_merge(['openssl', 'cms', '-stream', '-encrypt', '-aes-256-cbc', '-outform', 'PEM'], $this->certs);
        $process = new Process($args);
        $process->setInput($value);
        $process->run();

        $errOutput = $process->getErrorOutput();
        if ($errOutput != "") {
            Log::error($errOutput);
        }

        return $process->getOutput();
    }
}
