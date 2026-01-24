<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['https://eduflex-frontend.onrender.com'], // Plus tard, on pourra mettre 'http://localhost:5173' pour plus de sécurité
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true, // Très important pour les sessions et cookies
];