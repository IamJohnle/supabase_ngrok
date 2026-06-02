<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'], // Allow all origins for development

    'allowed_origins_patterns' => [
        '#.*\.flutterflow\.io$#',      // Flutter Flow debug domains
        '#.*\.run\.app$#',              // Google Cloud Run apps
        '#.*\.ngrok(-free)?\.dev$#',    // ngrok tunneling
    ],

    'allowed_headers' => ['*', 'ngrok-skip-browser-warning'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
