<?php

declare(strict_types=1);

namespace App\Services\UziPilot;

use App\Exceptions\UziPilotAuthException;
use App\Models\LoginActivity;
use RuntimeException;

class UziPilotResponse
{
    public function __construct(
        public string $iss,
        public int $exp,
        public int $nbf,
        public string $uraNumber,
        public string $uziNumber,
        public array $roleCodes,
        public string $email = '',
        public ?UziPilotLoa $loa = null,
        public string $name = '',
        public string $authMethod = '',
    ) {
        if (empty($email)) {
            $this->email = $uziNumber . '@uzi.pas';
        }
        if (empty($name)) {
            $this->name = $uziNumber;
        }
    }

    public static function getFromUserInfo(object $userInfo): UziPilotResponse
    {
        self::checkMissingUserInfoObjectFields($userInfo);

        $uraNumber = "";
        $roleCodes = [];

        $relation = $userInfo->relations[0] ?? null;
        if ($relation !== null) {
            $uraNumber = $relation->ura;
            foreach ($relation->roles as $role) {
                $roleCodes[] = $role;
            }
        }

        $loa = null;
        if (!empty($userInfo->loa_authn)) {
            $loa = UziPilotLoa::from($userInfo->loa_authn);
        }

        $name = $userInfo->initials ?? '';
        if (!empty($userInfo->surname)) {
            if (!empty($userInfo->surname_prefix)) {
                $name .= ' ' . $userInfo->surname_prefix;
            }
            $name .= ' ' . $userInfo->surname;
        }

        return new self(
            iss: $userInfo->iss ?? '',
            exp: $userInfo->exp ?? 0,
            nbf: $userInfo->nbf ?? 0,
            uraNumber: $uraNumber,
            uziNumber: $userInfo->uzi_id ?? '',
            roleCodes: $roleCodes,
            loa: $loa,
            name: $name,
            authMethod: self::mapLoginActivityLocation($userInfo->auth_method ?? '', $userInfo->uzi_id ?? ''),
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

    protected static function checkMissingUserInfoObjectFields(object $userInfo): void
    {
        $requiredKeys = ["relations", "initials", "surname", "surname_prefix", "uzi_id", "auth_method"];
        $missingKeys = [];
        foreach ($requiredKeys as $key) {
            if (!property_exists($userInfo, $key)) {
                $missingKeys[] = $key;
            }
        }
        if (count($missingKeys) > 0) {
            throw new RuntimeException("Missing keys in userinfo: " . implode(', ', $missingKeys));
        }
    }

    protected static function mapLoginActivityLocation(string $authMethod, string $uziId): string
    {
        return match ($authMethod) {
            'digid' => LoginActivity::FROM_UZIPILOT_DIGID,
            'digid_mock' => LoginActivity::FROM_UZIPILOT_DIGID_MOCK,
            'irma' => LoginActivity::FROM_UZIPILOT_YIVI,
            'uzipas' => LoginActivity::FROM_UZIPILOT_UZIPAS,
            default => throw new UziPilotAuthException("Unknown uzi pilot auth method: $authMethod for user: $uziId"),
        };
    }
}
