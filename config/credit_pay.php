<?php

use Illuminate\Support\Str;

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

        // 'private' => env('PRIVATE_KEY', 'PRI_DEMO_AC5F192BBDEDBE1'),
        // 'public' => env('PUBLIC_KEY', 'PUB_DEMO_AC5F192BBDEDBDC'),
        // 'amount' => env('AMOUNT', '5000'),
        'private' => env('PRIVATE_KEY', 'PUBKUHD9L6CBULPIVSCTPP0JHI0ULKXXY'),
        'public' => env('PUBLIC_KEY', 'PRIGFZLPY5LSDGBQ0CPN97OSF9KF4CZMF'),
        'amount' => env('AMOUNT', '5000'),
    ],

   
    'amount' => 500
];
