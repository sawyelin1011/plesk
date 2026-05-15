<?php

function env_get(string $key, $default = null)
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }
    return $value;
}

function env_bool(string $key, bool $default = false): bool
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }
    $value = strtolower(trim($value));
    return in_array($value, ['1', 'true', 'yes', 'on'], true);
}

function env_int(string $key, int $default = 0): int
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }
    return (int) $value;
}

function load_dotenv(string $filePath): void
{
    if (!is_file($filePath) || !is_readable($filePath)) {
        return;
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v);

        if ($k === '' || getenv($k) !== false) {
            continue;
        }

        if (strlen($v) >= 2) {
            $q = $v[0];
            if (($q === '"' || $q === "'") && $v[strlen($v) - 1] === $q) {
                $v = substr($v, 1, -1);
            }
        }

        putenv($k . '=' . $v);
        $_ENV[$k] = $v;
    }
}
