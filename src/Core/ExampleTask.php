<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Ejemplo de una tarea del "otro proyecto".
 * Reemplaza este archivo por tus clases reales (o llámalas desde aquí).
 */
final class ExampleTask
{
    public function run(string $input): string
    {
        $text = trim($input);
        if ($text === '') {
            return 'Dime qué debo procesar. Ejemplo: /tarea generar reporte';
        }

        // Aquí iría tu código original: consulta SQL, API, archivo, etc.
        return 'Tarea ejecutada: ' . $text;
    }
}
