# Unir un bot de Telegram y otro proyecto PHP

No copies un proyecto dentro del otro. Lo que se junta es **una sola lógica de negocio** y **dos formas de usarla**. Telegram es solo la puerta de entrada.

```text
Usuario de Telegram
        │
        ▼
   Bot (comandos, mensajes)
        │  llama a
        ▼
   Core (el otro proyecto: BD, APIs, cálculos)
```

- `src/Bot/` — habla con Telegram (webhook, comandos, respuestas).
- `src/Core/` — hace el trabajo real. Aquí va el otro proyecto PHP.
- `src/Shared/` — config, logs, arranque. Lo usan los dos.

El bot **no** debe tener SQL, HTML ni reglas de negocio. Solo traduce un mensaje (`/tarea ...`) en una llamada a `AppService`.

## Cómo migrar tus 2 proyectos

### 1. Deja el bot delgado

Si tu bot actual mezcla `file_get_contents('https://api.telegram.org/...')` con consultas o cálculos, corta eso en dos:

| Antes (mezclado) | Después |
| --- | --- |
| Recibir update de Telegram | `public/webhook.php` + `UpdateHandler` |
| Entender `/start`, `/tarea` | `UpdateHandler::route()` |
| Consultar BD / generar PDF / llamar API | `src/Core/` |
| Contestar al chat | `TelegramClient::sendMessage()` |

### 2. Mueve el segundo proyecto a `src/Core/`

1. Copia tus clases útiles (no el `index.php` de una web, si lo hay).
2. Expón **un servicio claro**. Ejemplo:

```php
// src/Core/AppService.php
public function runExampleTask(string $input): string
{
    // Aquí llamas a TU código original
    return $this->exampleTask->run($input);
}
```

3. El bot ya llama a ese método desde `/tarea`. Cambia `ExampleTask` por tus clases.

Si el otro proyecto era una web (`$_GET`, `echo`, formularios), extrae la parte que **hace** el trabajo a una clase y deja el HTML fuera. El bot necesita un `string` (o datos) para responder, no una página.

### 3. Comparte config y secretos

Un solo `.env` para token del bot, URL y (si aplica) la misma base de datos:

```env
TELEGRAM_BOT_TOKEN=...
TELEGRAM_WEBHOOK_SECRET=...
APP_URL=https://tu-dominio.com
```

Copia `.env.example` a `.env` y rellena valores. No subas `.env` a git.

## Arranque

1. Crea el bot con [@BotFather](https://t.me/BotFather) y copia el token.
2. Sube este código a un hosting PHP con **HTTPS**.
3. Configura `.env`.
4. Registra el webhook:

```bash
php bin/webhook.php set
php bin/webhook.php info
php bin/webhook.php me
```

Por defecto la URL queda así: `https://tu-dominio.com/public/webhook.php`.

Si usas Apache/Nginx, apunta el document root a `public/` y entonces usa `https://tu-dominio.com/webhook.php` (ajusta `bin/webhook.php` si cambias esa ruta).

Telegram **exige HTTPS**. En local no llega el webhook; usa un túnel (`ngrok`, Cloudflare Tunnel) o despliega.

## Comandos de ejemplo

| Comando | Qué hace |
| --- | --- |
| `/start` | Saludo |
| `/tarea texto` | Ejecuta la lógica de `Core\ExampleTask` |
| `/ayuda` | Lista comandos |

Cuando pegues tu proyecto real, añade un comando nuevo en `UpdateHandler` y un método en `AppService`. No pongas la lógica dentro del `match` del bot.

## Dos proyectos, un repo (esta carpeta)

```text
public/webhook.php     ← único URL que Telegram llama
src/Bot/               ← proyecto 1: bot
src/Core/              ← proyecto 2: lo que el bot va a hacer
src/Shared/            ← común
bin/webhook.php        ← registrar / borrar webhook
```

Si más adelante quieres una web o una API REST, **reutiliza `src/Core/`**. No dupliques la lógica: la web y el bot deben llamar a las mismas clases.

## Composer (opcional)

```bash
composer install
```

Si no usas Composer, `src/autoload.php` carga las clases `App\...` igual.
