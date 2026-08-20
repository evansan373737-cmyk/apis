<?php

declare(strict_types=1);

namespace App\Bot;

use App\Core\AppService;
use App\Shared\Logger;

final class UpdateHandler
{
    public function __construct(
        private readonly TelegramClient $telegram,
        private readonly AppService $app,
        private readonly Logger $logger
    ) {
    }

    public function handle(array $update): void
    {
        $message = $update['message'] ?? $update['edited_message'] ?? null;
        if (!is_array($message)) {
            return;
        }

        $chatId = $message['chat']['id'] ?? null;
        $text = trim((string) ($message['text'] ?? ''));
        $name = (string) ($message['from']['first_name'] ?? '');

        if ($chatId === null || $text === '') {
            return;
        }

        try {
            $reply = $this->route($text, $name);
            $this->telegram->sendMessage($chatId, $reply);
        } catch (\Throwable $e) {
            $this->logger->error('Fallo al procesar update', [
                'error' => $e->getMessage(),
                'chat_id' => $chatId,
            ]);
            $this->telegram->sendMessage($chatId, 'Ocurrió un error al ejecutar la tarea. Revisa los logs.');
        }
    }

    private function route(string $text, string $name): string
    {
        $command = $this->commandName($text);
        $argument = $this->commandArgument($text);

        return match ($command) {
            '/start' => $this->app->welcome($name),
            '/ayuda', '/help' => $this->help(),
            '/tarea' => $this->app->runExampleTask($argument),
            default => "No reconozco ese comando.\n\n" . $this->help(),
        };
    }

    private function help(): string
    {
        return "Comandos:\n"
            . "/start — iniciar\n"
            . "/tarea [texto] — ejecuta la lógica del otro proyecto\n"
            . "/ayuda — esta ayuda";
    }

    private function commandName(string $text): string
    {
        $first = explode(' ', $text, 2)[0];
        $first = explode('@', $first, 2)[0];

        return strtolower($first);
    }

    private function commandArgument(string $text): string
    {
        $parts = explode(' ', $text, 2);

        return isset($parts[1]) ? trim($parts[1]) : '';
    }
}
