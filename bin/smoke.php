#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Core\AppService;
use App\Core\ExampleTask;

$root = dirname(__DIR__);
require $root . '/src/autoload.php';

$app = new AppService(new ExampleTask());

$welcome = $app->welcome('Luis');
if (!str_contains($welcome, 'Luis')) {
    fwrite(STDERR, "Fallo: welcome no incluye el nombre\n");
    exit(1);
}

$empty = $app->runExampleTask('  ');
if (!str_contains($empty, 'Dime qué debo procesar')) {
    fwrite(STDERR, "Fallo: tarea vacía\n");
    exit(1);
}

$done = $app->runExampleTask('generar reporte');
if ($done !== 'Tarea ejecutada: generar reporte') {
    fwrite(STDERR, "Fallo: tarea con texto\n");
    exit(1);
}

echo "OK: Core responde y el bot puede llamarlo.\n";
