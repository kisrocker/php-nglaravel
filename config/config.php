<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Angular Output Path
    |--------------------------------------------------------------------------
    |
    | Determines Angulars path inside the public folder.
    |
    */

    'output' => env('NG_OUTPUT_PATH', 'assets/angular'),

    /*
    |--------------------------------------------------------------------------
    | Excepted Routes
    |--------------------------------------------------------------------------
    |
    | Determines the beginning of routes that should not be forwarded to angular.
    | Routes registered in Laravel always take precedence, so this is only about
    | unknown URLs that should result in a 404. The entries are regular expressions.
    |
    */

    'except_routes' => ['api'],


    /*
    |--------------------------------------------------------------------------
    | Route Middleware Configuration
    |--------------------------------------------------------------------------
    |
    | Configurations for the route.
    |
    */

    'middleware' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Cache Store
    |--------------------------------------------------------------------------
    |
    | The cache store for the asset names read from Angulars stats file. They are
    | refreshed when the file changes. Set it to null to disable caching.
    |
    */

    'cache_store' => env('NG_CACHE_STORE', 'file'),

];
