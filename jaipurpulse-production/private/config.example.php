<?php
declare(strict_types=1);

/*
 * Copy to config.php outside the public document root.
 * Generate APP_KEY with: php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
 */
return [
    'app_name' => 'JaipurPulse',
    'base_url' => 'https://your-domain.example',
    'app_key' => 'REPLACE_WITH_64_HEX_CHARACTERS',
    'timezone' => 'Asia/Kolkata',
    'session_name' => 'jaipurpulse_session',
    'secure_cookies' => true,
    'admin_session_minutes' => 60,
    'lead_retention_days' => 365,
    'mail_from' => 'noreply@your-domain.example',
    'mail_to' => 'you@your-domain.example',
    'send_email_notifications' => false,
];
