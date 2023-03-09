<?php

declare(strict_types=1);

use MinVWS\PUZI\UziConstants;

return [

    // True if the CA must be checked on the x509 certificate
    'strict_ca_check' => env('UZI_STRICT_CA_CHECK', true),

    // Which card types are allowed to log in
    'allowed_types' => [
        UziConstants::UZI_TYPE_CARE_PROVIDER,
    ],

    // When CARE_PROVIDER, which roles are allowed to log in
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

    // The CA certificates to use for validating the UZI certificate. Must be concatenated in a single file.
    'ca_certs_path' => env('UZI_CA_CERTS_PATH', null),

    'pilot' => [
        'oidc_client' => [
            'enabled' => env('UZI_PILOT_OIDC_CLIENT_ENABLED', false),
            'issuer' => env('UZI_PILOT_OIDC_CLIENT_ISSUER', ''),
            'id' => env('UZI_PILOT_OIDC_CLIENT_ID', ''),
            'decryption_key_path' => env('UZI_PILOT_OIDC_CLIENT_KEY_PATH', ''),
        ],
    ],
];
