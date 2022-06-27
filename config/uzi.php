<?php

declare(strict_types=1);

use MinVWS\PUZI\UziConstants;

return [

    // True if the CA must be checked on the x509 certificate
    'strict_ca_check' => env('UZI_STRICT_CA_CHECK', true),

    'allowed_types' => [
        UziConstants::UZI_TYPE_CARE_PROVIDER,
        UziConstants::UZI_TYPE_NAMED_EMPLOYEE
    ],

    'allowed_roles' => [
        UziConstants::UZI_ROLE_DOCTOR,
        UziConstants::UZI_ROLE_PHARMACIST,
        UziConstants::UZI_ROLE_NURSE,
        UziConstants::UZI_ROLE_PHYS_ASSISTANT,
    ],

    'admin_roles' => [
        UziConstants::UZI_ROLE_DOCTOR,
        UziConstants::UZI_ROLE_PHARMACIST,
    ],

    'pilot' => [
        'oidc_client' => [
            'enabled' => env('UZI_PILOT_OIDC_CLIENT_ENABLED', false),
            'issuer' => env('UZI_PILOT_OIDC_CLIENT_ISSUER', ''),
            'id' => env('UZI_PILOT_OIDC_CLIENT_ID', ''),
            'decryption_key_path' => env('UZI_PILOT_OIDC_CLIENT_KEY_PATH', ''),
        ],
    ],
];
