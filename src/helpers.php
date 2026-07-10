<?php

declare(strict_types=1);

use App\Core\Csrf;

// Every helper is guarded with function_exists because illuminate/support
// (pulled in by Eloquent) ships some same-named helpers, e.g. e().

if (!function_exists('e')) {
    /**
     * Escape a value for safe HTML output. Use it on EVERY dynamic value in views.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('base_path')) {
    /**
     * Absolute path to the project root (optionally suffixed).
     */
    function base_path(string $path = ''): string
    {
        return dirname(__DIR__) . ($path !== '' ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('public_path')) {
    function public_path(string $path = ''): string
    {
        return base_path('public' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
    }
}

if (!function_exists('view_path')) {
    function view_path(string $view): string
    {
        return base_path('views/' . str_replace('.', '/', $view) . '.php');
    }
}

if (!function_exists('url')) {
    /**
     * URL for a route path, honoring APP_URL when the app lives in a subfolder.
     */
    function url(string $path = '/'): string
    {
        $base = rtrim($_ENV['APP_URL'] ?? '', '/');

        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Hidden CSRF input — include it in every <form method="post">.
     */
    function csrf_field(): string
    {
        return '<input type="hidden" name="' . Csrf::INPUT_NAME . '" value="' . e(Csrf::token()) . '">';
    }
}

if (!function_exists('dd')) {
    /**
     * Quick debug: dump values and stop.
     */
    function dd(mixed ...$values): never
    {
        echo '<pre>';
        foreach ($values as $value) {
            var_dump($value);
        }
        echo '</pre>';
        exit;
    }
}
