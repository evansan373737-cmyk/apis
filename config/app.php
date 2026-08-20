<?php

declare(strict_types=1);

return [
    'timezone' => getenv('APP_TIMEZONE') ?: 'UTC',
    'url' => rtrim((string) getenv('APP_URL'), '/'),
    'telegram' => [
        'token' => (string) getenv('TELEGRAM_BOT_TOKEN'),
        'webhook_secret' => (string) getenv('TELEGRAM_WEBHOOK_SECRET'),
        'api_url' => 'https://api.telegram.org/bot',
    ],
];
