<?php


return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Autoriser uniquement ton frontend en prod
    'allowed_origins' => ['https://eduflex-frontend.onrender.com'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Si tu utilises Sanctum / cookies
    'supports_credentials' => true,
];


