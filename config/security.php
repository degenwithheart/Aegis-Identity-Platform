<?php
/**
 * Security Configuration
 */

return [
    'pepper' => getenv('SECURE_STATIC_PEPPER'),
    
    'session' => [
        'lifetime' => (int) getenv('SESSION_LIFETIME') ?: 3600,
        'cookie_httponly' => true,
        'cookie_secure' => true,
        'cookie_samesite' => 'Strict',
    ],
    
    'ai_defense' => [
        'enabled' => getenv('AI_DEFENSE_ENABLED') === 'true',
        'bot_detection' => getenv('BOT_DETECTION_ENABLED') === 'true',
        'honeypot' => getenv('HONEYPOT_ENABLED') === 'true',
        'behavioral_analysis' => getenv('BEHAVIORAL_ANALYSIS_ENABLED') === 'true',
        'fingerprint_validation' => getenv('FINGERPRINT_VALIDATION') === 'true',
    ],
    
    'rate_limiting' => [
        'per_minute' => (int) getenv('RATE_LIMIT_REQUESTS_PER_MINUTE') ?: 20,
        'per_hour' => (int) getenv('RATE_LIMIT_REQUESTS_PER_HOUR') ?: 500,
    ],
];
