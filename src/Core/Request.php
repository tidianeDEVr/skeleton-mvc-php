<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    /**
     * The request path, without query string or trailing slash (e.g. "/users/5").
     */
    public function path(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        return $path === '/' ? '/' : rtrim($path, '/');
    }

    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function isPost(): bool
    {
        return $this->method() === 'POST';
    }

    /**
     * Sanitized request body (POST) or query (GET) as an associative array.
     */
    public function body(): array
    {
        $source = $this->isPost() ? $_POST : $_GET;
        $body = [];

        foreach ($source as $key => $value) {
            $body[$key] = is_string($value) ? trim($value) : $value;
        }

        return $body;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body()[$key] ?? $default;
    }

    /**
     * An uploaded file entry from $_FILES, or null when absent or empty.
     */
    public function file(string $key): ?array
    {
        $file = $_FILES[$key] ?? null;

        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        return $file;
    }
}
