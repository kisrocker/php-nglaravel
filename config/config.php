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
    | Prefix and Domain
    |--------------------------------------------------------------------------
    |
    | Limits angular to a part of your site, e.g. 'admin' or 'app.example.com'.
    | By default it handles the whole site on every domain.
    |
    */

    'prefix' => env('NG_PREFIX', ''),

    'domain' => env('NG_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Route Name
    |--------------------------------------------------------------------------
    |
    | Change it if your application already has a route with this name.
    |
    */

    'route_name' => 'index',

    /*
    |--------------------------------------------------------------------------
    | Excepted Routes
    |--------------------------------------------------------------------------
    |
    | Determines the beginning of routes that should not be forwarded to angular.
    | Routes registered in Laravel always take precedence, so this is only about
    | unknown URLs that should result in a 404. The entries are regular expressions
    | and relative to the prefix.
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
    | Page
    |--------------------------------------------------------------------------
    |
    | The title of the page, null uses the name of your application, and the
    | element your angular root component is rendered into.
    |
    */

    'title' => null,

    'root' => 'app-root',

    /*
    |--------------------------------------------------------------------------
    | Shared Values
    |--------------------------------------------------------------------------
    |
    | Values to hand over to angular, e.g. ['apiUrl' => env('APP_URL').'/api'].
    | Everyone can read them in the page source, so never put secrets in here.
    |
    */

    'shared' => [],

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
