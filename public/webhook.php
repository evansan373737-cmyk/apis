<?php

declare(strict_types=1);

use App\Bot\TelegramClient;
use App\Bot\UpdateHandler;
use App\Core\AppService;
use App\Core\ExampleTask;
use App\Shared\Bootstrap;
use App\Shared\Logger;

$root = dirname(__DIR__);
$composerAutoload = $root . '/vendor/autoload.php';
require is_file($composerAutoload) ? $composerAutoload : $root . '/src/autoload.php';

$config = Bootstrap::init($root);
$logger = new Logger($root . '/storage/logs/bot.log');

$expectedSecret = $config['telegram']['webhook_secret'];
$receivedSecret = $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? '';

if ($expectedSecret === '' || !hash_equals($expectedSecret, (string) $receivedSecret)) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

$raw = file_get_contents('php://input');
$update = json_decode((string) $raw, true);

if (!is_array($update)) {
    http_response_code(400);
    echo 'Bad request';
    exit;
}

$telegram = new TelegramClient(
    $config['telegram']['token'],
    $config['telegram']['api_url']
);

$handler = new UpdateHandler(
    $telegram,
    new AppService(new ExampleTask()),
    $logger
);

$handler->handle($update);

http_response_code(200);
echo 'OK';
