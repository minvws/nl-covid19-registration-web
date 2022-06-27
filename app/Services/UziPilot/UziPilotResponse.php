<?php

declare(strict_types=1);

namespace App\Services\UziPilot;

use Jose\Easy\ParameterBag;

class UziPilotResponse
{
    public function __construct(
        public string $requestId,
        public string $iss,
        public int $exp,
        public int $nbf,
        public string $uraNumber,
        public string $uziNumber,
        public array $roleCodes,
        public string $email = ''
    ) {
        if (empty($email)) {
            $this->email = $uziNumber . '@uzi.pas';
        }
    }

    public static function getFromParameterBag(ParameterBag $data): UziPilotResponse
    {
        $roleCodes = [];
        if ($data->has('roleCodes') && is_array($data->get('roleCodes'))) {
            $roleCodes = $data->get('roleCodes');
        }

        return new self(
            requestId: $data->get('request-id'),
            iss: $data->get('iss'),
            exp: $data->get('exp'),
            nbf: $data->get('nbf'),
            uraNumber: $data->get('uraNumber'),
            uziNumber: $data->get('uziNumber'),
            roleCodes: $roleCodes,
        );
    }

    public function hasRole(string $role): bool
    {
        foreach ($this->roleCodes as $roleCode) {
            if (str_starts_with($roleCode, $role)) {
                return true;
            }
        }

        return false;
    }

    public function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }
        return false;
    }
}
