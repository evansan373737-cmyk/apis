<?php

declare(strict_types=1);

namespace App\Shared;

final class Bootstrap
{
    public static function init(string $root): array
    {
        Env::load($root . '/.env');

        $config = require $root . '/config/app.php';
        date_default_timezone_set($config['timezone']);

        return $config;
    }
}
