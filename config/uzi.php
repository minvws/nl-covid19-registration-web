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

    'max_enabled' => env('UZI_MAX_ENABLED', false),
    'response_type' => env('UZI_RESPONSE_TYPE', ''),
    'client_id' => env('UZI_CLIENT_ID', ''),
    'redirect_uri' => env('UZI_REDIRECT_URI', ''),
    'issuer_uri' => env('UZI_ISSUER', ''),
    'scope' => env('UZI_SCOPE', ''),
    'issuer' => env('UZI_ISSUER', ''),
    'valid_issuer_certificates' => explode(',', env('UZI_VALID_ISSUER_CERTIFICATES', '')),
    'decryption_key' => env('UZI_DECRYPTION_KEY', ''),
    'authorization_server_uri' => env('UZI_AUTHORIZATION_SERVER_URI', ''),
];
