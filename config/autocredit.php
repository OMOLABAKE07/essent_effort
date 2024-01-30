<?php
return [

    /*
    |--------------------------------------------------------------------------
    | Default Cache Store
    |--------------------------------------------------------------------------
    |
    | This option controls the default cache connection that gets used while
    | using this caching library. This connection is used when another is
    | not explicitly specified when executing a given caching function.
    |
    */

    'default' => env('CACHE_DRIVER', 'file'),

    /*
    |--------------------------------------------------------------------------
    | Cache Stores
    |--------------------------------------------------------------------------
    |
    | Here you may define all of the cache "stores" for your application as
    | well as their drivers. You may even define multiple stores for the
    | same cache driver to group types of items stored in your caches.
    |
    | Supported drivers: "apc", "array", "database", "file",
    |            "memcached", "redis", "dynamodb", "null"
    |
    */

    'keys' => [

        'private' => env('AUTO_CREDIT_PRI_KEY', 'SEC_KEY_HFLGOUDVBEJW9PRQ1WDUVJ6YS2U4BKP9'),
        'public' => env('AUTO_CREDIT_PUB_KEY', 'PUB_KEY_WMZEYBRU1O1RSSPYG04ARYCDI4FTCUKJ'),
        'merchant_id' => env('AUTO_CREDIT_MERCHANT_ID', '10001'),
        'school_rev_code' => env('AUTO_CREDIT_REVENUE_ID', 'REV_852755901875'),
        'reserve_rev_code' => env('AUTO_CREDIT_REVENUE_ID_RESERVE', 'REV_206346108827'),
        'ministry_rev_code' => env('AUTO_CREDIT_REVENUE_ID_MINISTRY', 'REV_430053000080'),

    ],
    'url' => [
        'creditpay' => env('AUTO_CREDIT_URL2', 'https://live-backend.creditpay.ng'),
    ],
    'amount' => 500
];
