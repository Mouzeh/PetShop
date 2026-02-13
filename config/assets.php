<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Assets Manifest
    |--------------------------------------------------------------------------
    */

    'default' => 'theme',

    /*
    |--------------------------------------------------------------------------
    | Assets Manifests
    |--------------------------------------------------------------------------
    |
    | Configured to match Vite's build output in public/build/
    |
    */

    'manifests' => [
        'theme' => [
            'path' => get_theme_file_path('public/build'),
            'url' => get_theme_file_uri('public/build'),
            'assets' => get_theme_file_path('public/build/manifest.json'),
            'bundles' => get_theme_file_path('public/build/entrypoints.json'),
        ],
    ],
];
