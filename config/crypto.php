<?php

declare(strict_types=1);

return [
    // X509 certificate for encrypting SMIME packages
    'certificates_recipients' => explode(",", env('RECIPIENT_CERTIFICATES', '')),

    // X509 certificate for encrypting SMIME packages for BRBA Signup
    'certificates_signup' => explode(",", env('SIGNUP_CERTIFICATES', '')),

    // Ed25519 public key part for client (javascript) side encryption of data before it enters the backend
    'frontend_pubkey' => env('FRONTEND_PUBKEY'),

    // 32 byte cryptographically random key used for at-rest encryption of fields in the database (not send to
    // other systems)
    'database_at_rest_key' => base64_decode(env('DATABASE_AT_REST_KEY', '')),

    // Token to request name details using BSN numbers
    'zkvi_bsn_token' => env("BSN_TOKEN"),

    // Token to request name details using BSN numbers
    'zkvi_pubkey_client' => env("ZKVI_PUBKEY_CLIENT"),

    // Zkvi certificate to talk to BSN endpoint (harrie-12)
    'zkvi_bsn_certificate' => env("BSN_SSL_CERTIFICATE"),

    // Zkvi certificate to talk to BSN endpoint (harrie-12)
    'zkvi_bsn_ssl' => env("BSN_SSL_KEY"),

    // Zkvi ca certificate to talk to BSN endpoint (harrie-12)
    'zkvi_bsn_ca' => env("BSN_SSL_CA"),
];
