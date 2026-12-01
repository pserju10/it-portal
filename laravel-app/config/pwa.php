<?php

return [

    'install-button' => true,

    'manifest' => [
        'name' => 'UCC IT Portal',
        'short_name' => 'UCC Portal',
        'background_color' => '#ffffff',
        'display' => 'standalone',
        'description' => 'UCC IT Portal Progressive Web Application.',
        'theme_color' => '#003366',
        'icons' => [
            [
                'src' => 'logo-192.png',
                'sizes' => '192x192',
                'type' => 'image/png',
            ],
            [
                'src' => 'logo.png',
                'sizes' => '512x512',
                'type' => 'image/png',
            ],
        ],
    ],

    'debug' => env('APP_DEBUG', false),

    'livewire-app' => false,
];


