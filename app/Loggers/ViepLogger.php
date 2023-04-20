<?php

declare(strict_types=1);

namespace App\Loggers;

use App\Models\ViepAuditLog;
use Illuminate\Support\Carbon;
use JsonException;
use MinVWS\Crypto\Laravel\Factory;
use MinVWS\Logging\Laravel\Loggers\LogEventInterface;
use MinVWS\Logging\Laravel\Loggers\LoggerInterface;

class ViepLogger implements LoggerInterface
{
    protected string $publicKey;

    public function __construct(string $publicKey)
    {
        $this->publicKey = $publicKey;
    }

    public function log(LogEventInterface $event): void
    {
        $data = $event->getMergedPiiData();
        if (isset($data['request'])) {
            try {
                $data['request'] = json_encode($data['request'], JSON_THROW_ON_ERROR);
            } catch (JsonException) {
            }
        }

        $sealbox = Factory::createSealboxCryptoService(null, $this->publicKey);
        $json = json_encode($data, JSON_THROW_ON_ERROR);
        $encryptedJson = base64_encode($sealbox->encrypt($json));

        ViepAuditLog::create([
            'created_at' => Carbon::now(),
            'request' => $encryptedJson,
        ]);
    }

    public function canHandleEvent(LogEventInterface $event): bool
    {
        return true;
    }
}
