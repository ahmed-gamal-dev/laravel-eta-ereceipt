<?php

declare(strict_types=1);

return [
    'environment' => env('ETA_ERECEIPT_ENVIRONMENT', 'preprod'),
    'client_id' => env('ETA_ERECEIPT_CLIENT_ID', ''),
    'client_secret' => env('ETA_ERECEIPT_CLIENT_SECRET', ''),
    'posserial' => env('ETA_ERECEIPT_POS_SERIAL', ''),
    'pososversion' => env('ETA_ERECEIPT_POS_OS_VERSION', ''),
    'posmodelframework' => env('ETA_ERECEIPT_POS_MODEL_FRAMEWORK', ''),
    'presharedkey' => env('ETA_ERECEIPT_POS_PRESHARED_KEY', ''),
    'cache_store' => env('ETA_ERECEIPT_CACHE_STORE'),
    'token_expiry_buffer' => env('ETA_ERECEIPT_TOKEN_EXPIRY_BUFFER') !== null ? (int) env('ETA_ERECEIPT_TOKEN_EXPIRY_BUFFER') : 300,
    'timeout' => env('ETA_ERECEIPT_TIMEOUT') !== null ? (int) env('ETA_ERECEIPT_TIMEOUT') : 30,
    'connect_timeout' => env('ETA_ERECEIPT_CONNECT_TIMEOUT') !== null ? (int) env('ETA_ERECEIPT_CONNECT_TIMEOUT') : 10,
    'base_url' => env('ETA_ERECEIPT_BASE_URL'),
    'identity_base_url' => env('ETA_ERECEIPT_IDENTITY_BASE_URL'),
    'api_base_url' => env('ETA_ERECEIPT_API_BASE_URL'),
    'default_seller_branch' => env('ETA_ERECEIPT_DEFAULT_SELLER_BRANCH'),
    'default_activity_code' => env('ETA_ERECEIPT_DEFAULT_ACTIVITY_CODE'),
    'buyer_threshold' => env('ETA_ERECEIPT_BUYER_THRESHOLD') !== null ? (string) env('ETA_ERECEIPT_BUYER_THRESHOLD') : '150000',
    'certificate_path' => env('ETA_ERECEIPT_CERTIFICATE_PATH'),
    'private_key_path' => env('ETA_ERECEIPT_PRIVATE_KEY_PATH'),
    'private_key_passphrase' => env('ETA_ERECEIPT_PRIVATE_KEY_PASSPHRASE'),
];
