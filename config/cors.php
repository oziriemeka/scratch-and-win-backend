<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'allowed_origins' => ['http://localhost:3000'],
    'max_age' => 0,
    'supports_credentials' => true,
    'allowed_origins_patterns' => [],
];



