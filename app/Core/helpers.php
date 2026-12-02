<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Csrf;
use App\Core\Session;

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return Config::get($key, $default);
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return Csrf::field();
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::getToken();
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        return Session::getFlash('_old_' . $key, $default);
    }
}

if (!function_exists('flash')) {
    function flash(string $key, mixed $default = null): mixed
    {
        return Session::getFlash($key, $default);
    }
}

if (!function_exists('has_flash')) {
    function has_flash(string $key): bool
    {
        return Session::hasFlash($key);
    }
}

if (!function_exists('base_path_prefix')) {
    /**
     * Detect subdirectory prefix when served from a non-root path (e.g. /lms/public on LAN IP).
     */
    function base_path_prefix(): string
    {
        $scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
        $dir = rtrim(dirname($scriptName), '/');
        if ($dir === '' || $dir === '.' || $dir === '/') {
            return '';
        }
        return $dir;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        $clean = '/' . ltrim($path, '/');
        return base_path_prefix() . $clean;
    }
}

if (!function_exists('app_url')) {
    /**
     * Resolve the active portal base URL from current request host or .env APP_URL.
     */
    function app_url(string $path = ''): string
    {
        $host = (string)($_SERVER['HTTP_HOST'] ?? '');
        if ($host !== '' && !str_contains($host, 'localhost') && !str_contains($host, '127.0.0.1')) {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
                || (($_SERVER['SERVER_PORT'] ?? 80) == 443);
            $scheme = $isHttps ? 'https' : 'http';
            $base = $scheme . '://' . $host . base_path_prefix();
        } else {
            $base = rtrim((string)Config::get('app.url', 'https://lms.test'), '/');
        }

        if ($path === '') {
            return $base;
        }
        return $base . '/' . ltrim($path, '/');
    }
}
