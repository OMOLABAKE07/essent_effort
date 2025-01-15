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
        'url' => env('SKOOLPAY_URL', "https://live.skoolpay.ng"),
        'private' => env('SKOOLPAY_PRIVATE_KEY', 'MGIyNjUxYWQyNDdkYzdkNmEzZTNhYTc2'),
        'public' => env('SKOOLPAY_PUBLIC_KEY', 'ZTliZDE2YWNkZTI1MzczMmQyODcwOWMw'),
        'merchant_id' => env('SKOOLPAY_MERCHANT_ID', 'SP42978316'),
        'amount' => env('AMOUNT', '500'),
        'google_map_key' => env('GOOGLE_MAP_API_KEY')
    ],
   
    'amount' => 500
];
