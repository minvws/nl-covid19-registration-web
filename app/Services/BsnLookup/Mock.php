<?php

declare(strict_types=1);

namespace App\Services\BsnLookup;

use App\Http\Requests\LookupBsnRequest;
use MinVWS\Crypto\Laravel\Factory;

class Mock implements BsnLookupInterface
{
    protected string $privKey;
    protected string $pubKey;

    protected array $mockData = [
        '000000012' => [
            'firstNames' => 'John',
            'prefixSurname' => 'van',
            'surname' => 'Dijk',
            'location' => 'Amsterdam',
            'dossiers' =>  '',
            'bsn_external' => '000000012',
        ],
        '000000024' => [
            'firstNames' => 'Mary',
            'prefixSurname' => 'de',
            'surname' => 'Vries',
            'location' => 'Zwaag',
            'dossiers' =>  '',
            'bsn_external' => '000000024',
        ],
    ];

    public function __construct(string $privKey, string $pubKey)
    {
        $this->privKey = $privKey;
        $this->pubKey = $pubKey;
    }

    public function lookup(LookupBsnRequest $request): array|false
    {
        // Decrypt the BSN we received from the frontend
        $cryptoService = Factory::createSealboxCryptoService($this->privKey, $this->pubKey);
        $bsn = $cryptoService->decrypt(base64_decode($request->get('bsn')));

        if (! isset($this->mockData[$bsn])) {
            return false;
        }

        // Encrypt the data we want to send back to the frontend with the ephemeral publickey that the frontend
        // has generated.
        $clientPubkey = base64_encode(hex2bin($request->get('pubkey')) ?: '');
        $cryptoService = Factory::createSealboxCryptoService(null, $clientPubkey);

        $data = $this->mockData[$bsn];
        foreach ($data as $k => $v) {
            $data[$k] = bin2hex($cryptoService->encrypt($v));
        }

        return $data;
    }
}
