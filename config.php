<?php
declare(strict_types=1);

/** Carrega um .env simples sem depender de bibliotecas externas. */
function env(string $key, ?string $default = null): ?string
{
    static $values = null;

    if ($values === null) {
        $values = [];
        $envFile = __DIR__ . DIRECTORY_SEPARATOR . '.env';

        if (is_readable($envFile)) {
            foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }

                [$name, $value] = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value);
                if (strlen($value) >= 2 && (($value[0] === '"' && substr($value, -1) === '"') || ($value[0] === "'" && substr($value, -1) === "'"))) {
                    $value = substr($value, 1, -1);
                }
                $values[$name] = $value;
            }
        }
    }

    return $values[$key] ?? getenv($key) ?: $default;
}

function appConfig(string $key, ?string $default = null): ?string
{
    return env($key, $default);
}

