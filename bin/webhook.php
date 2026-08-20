#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Bot\TelegramClient;
use App\Shared\Bootstrap;

$root = dirname(__DIR__);
$composerAutoload = $root . '/vendor/autoload.php';
require is_file($composerAutoload) ? $composerAutoload : $root . '/src/autoload.php';

$config = Bootstrap::init($root);

$token = $config['telegram']['token'];
$secret = $config['telegram']['webhook_secret'];
$appUrl = $config['url'];

if ($token === '' || $secret === '' || $appUrl === '') {
    fwrite(STDERR, "Falta TELEGRAM_BOT_TOKEN, TELEGRAM_WEBHOOK_SECRET o APP_URL en .env\n");
    exit(1);
}

$telegram = new TelegramClient($token, $config['telegram']['api_url']);
$webhookUrl = $appUrl . '/public/webhook.php';

$action = $argv[1] ?? 'set';

$result = match ($action) {
    'set' => $telegram->setWebhook($webhookUrl, $secret),
    'delete' => $telegram->deleteWebhook(),
    'info' => $telegram->getWebhookInfo(),
    'me' => $telegram->getMe(),
    default => null,
};

if ($result === null) {
    fwrite(STDERR, "Uso: php bin/webhook.php [set|delete|info|me]\n");
    exit(1);
}

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
