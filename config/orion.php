<?php

return [
    'namespaces' => [
        'models' => 'App\\Models\\',
        'controllers' => 'App\\Http\\Controllers\\Api\\',
    ],
    'auth' => [
        'guard' => 'sanctum',
    ],
    'specs' => [
        'info' => [
            'title' => env('APP_NAME'),
            'description' => 'Loaban permet de confier vos biens pour leurs transports grace au professionnels',
            'terms_of_service' => null,
            'contact' => [
                'name' => 'MESSAN Folly Habib',
                'url' => null,
                'email' => 'messanfollyh@gmail.com',
            ],
            'license' => [
                'name' => null,
                'url' => null,
            ],
            'version' => '1.0.0',
        ],
        'servers' => [
            ['url' => env('APP_URL').'/', 'description' => 'Default Environment'],
        ],
        'tags' => [],
    ],
    'transactions' => [
        'enabled' => true,
    ],
    'search' => [
        'case_sensitive' => true,
        /*
         |--------------------------------------------------------------------------
         | Max Nested Depth
         |--------------------------------------------------------------------------
         |
         | This value is the maximum depth of nested filters.
         | You will most likely need this to be maximum at 1, but
         | you can increase this number, if necessary. Please
         | be aware that the depth generate dynamic rules and can slow
         | your application if someone sends a request with thousands of nested
         | filters.
         |
         */
        'max_nested_depth' => 1,
    ],

    'use_validated' => true,
];
