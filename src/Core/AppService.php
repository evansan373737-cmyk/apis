<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Punto de entrada de la lógica de negocio.
 *
 * El bot de Telegram NO debe contener reglas de negocio.
 * Cada comando llama a este servicio (o a servicios más específicos).
 *
 * Aquí es donde pegas/adaptas el "otro proyecto PHP":
 * - conectores a BD
 * - cálculos
 * - llamadas a APIs
 * - reportes, etc.
 */
final class AppService
{
    public function __construct(private readonly ExampleTask $exampleTask)
    {
    }

    public function welcome(string $name): string
    {
        $safe = $name !== '' ? $name : 'usuario';

        return "Hola, {$safe}.\n\n"
            . "Este bot ya está unido a la lógica de negocio.\n"
            . "Usa /tarea para ejecutar una acción del otro proyecto.\n"
            . "Usa /ayuda para ver comandos.";
    }

    public function runExampleTask(string $input): string
    {
        return $this->exampleTask->run($input);
    }
}
