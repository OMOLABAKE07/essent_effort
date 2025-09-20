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

    'state_id' => env('STATE_ID', 27),
    'edutams_notification_email' => env('EDUTAMS_NOTIFICATION_MAIL', 'notifications@edutams.net')
];
