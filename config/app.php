<?php
/**
 * Application Configuration
 */

return [
    'name' => getenv('APP_NAME') ?: 'Aegis Identity Platform',
    'env' => getenv('APP_ENV') ?: 'production',
    'debug' => getenv('APP_DEBUG') === 'true',
    'url' => getenv('APP_URL') ?: 'http://localhost',
    'key' => getenv('APP_KEY'),
    
    'timezone' => 'UTC',
    'locale' => 'en',
];
