<?php

return [
    // X509 certificate for encrypting SMIME packages
    'certificate_recipient' => env('CERTIFICATE_RECIPIENT'),

    // Ed25519 public key part for client (javascript) side encryption of data before it enters the backend
    'pubkey_client' => env('PUBKEY_CLIENT'),

    // 32 byte cryptographically random key used for at-rest encryption of fields in the database (not send to
    // other systems)
    'local_key' => base64_decode(env('LOCAL_KEY')),
];
