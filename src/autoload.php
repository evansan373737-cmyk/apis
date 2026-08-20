<?php

declare(strict_types=1);

/**
 * Autoload mínimo si aún no corriste `composer install`.
 * Con Composer, public/webhook.php usa vendor/autoload.php.
 */
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($path)) {
        require $path;
    }
});
