<?php

declare(strict_types=1);

return [
    // X509 certificate for encrypting SMIME packages
    'certificates_recipients' => explode(",", env('RECIPIENT_CERTIFICATES', '')),

    // Ed25519 public key part for client (javascript) side encryption of data before it enters the backend
    'pubkey_client' => env('PUBKEY_CLIENT'),

    // 32 byte cryptographically random key used for at-rest encryption of fields in the database (not send to
    // other systems)
    'local_key' => base64_decode(env('LOCAL_KEY', '')),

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

    // Key to decrypt inspection requests coming from harrie-5
    // Data will be encrypted again by the frontend / client / javascript
    'inspections_key' => base64_decode(env('INSPECTIONS_KEY', '')),

    // Public key to encrypt inspection information 'on the way back' from harrie-5
    'inspections_public_key' => base64_decode(env('INSPECTIONS_PUBLIC_KEY', '')),

    // Key to decrypt audit requests coming from harrie-5
    // Data will be encrypted again by the frontend / client / javascript
    'audits_key' => base64_decode(env('AUDITS_KEY', '')),

    // Public key to encrypt inspection information 'on the way back' from harrie-5
    'audits_public_key' => base64_decode(env('AUDITS_PUBLIC_KEY', ''))
];
