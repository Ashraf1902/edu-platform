<?php

return [
    'base_url' => env('PAYMOB_BASE_URL', 'https://accept.paymob.com/api'),

    // From Paymob Dashboard → Settings → Account Info.
    'api_key' => env('PAYMOB_API_KEY'),

    // From Paymob Dashboard → Developers → Payment Integrations.
    // Card integration ID and (optional) mobile-wallet integration ID.
    'integration_id_card' => env('PAYMOB_INTEGRATION_ID_CARD'),
    'integration_id_wallet' => env('PAYMOB_INTEGRATION_ID_WALLET'),

    // From Paymob Dashboard → Developers → Payment Integrations → iFrames.
    'iframe_id' => env('PAYMOB_IFRAME_ID'),

    // From Paymob Dashboard → Developers → Payment Integrations → HMAC secret,
    // used to verify that callback/webhook requests genuinely came from Paymob.
    'hmac_secret' => env('PAYMOB_HMAC'),

    'currency' => env('PAYMOB_CURRENCY', 'EGP'),

    'mock' => env('PAYMOB_MOCK', false),

];
