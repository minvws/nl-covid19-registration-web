<?php

return [
    'certificate_recipient' => env('CERTIFICATE_RECIPIENT'),
    'pubkey_client' => env('PUBKEY_CLIENT'),
    'local_key' => base64_decode(env('LOCAL_KEY')),
];
