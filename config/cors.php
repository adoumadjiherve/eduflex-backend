<?php


return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'], // ou ['https://ton-frontend.vercel.app']
    'allowed_headers' => ['*'],
    'supports_credentials' => false,
];