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

        'private' => env('BPMS_PRIVATE_KEY', 'SEC_KEY_HFLGOUDVBEJW9PRQ1WDUVJ6YS2U4BKP9'),
        'public' => env('BPMS_PUBLIC_KEY', 'PUB_KEY_WMZEYBRU1O1RSSPYG04ARYCDI4FTCUKJ'),
        'school_key' => env('BPMS_SCHOOL_CODE', '10001'),
        'school_rev_code' => env('BPMS_SCHOOL_REV_CODE', '100010011114021'),

    ],
    'url' => [
        'edutams_bpms' => env('EDUTAMS_BPMS_URL'),
        'ogmoest_callback' => env('OGMOEST_CALLBACK_URL'),
    ],
    'placement_amount' => 500
];
