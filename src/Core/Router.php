<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\ErrorController;

class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(Request $request): void
    {
        if ($request->isPost() && !Csrf::validate($request->input(Csrf::INPUT_NAME))) {
            Response::status(419);
            exit('Page expired: invalid CSRF token. Go back, refresh the form and try again.');
        }

        [$handler, $params] = $this->match($request->method(), $request->path());

        if ($handler === null) {
            (new ErrorController())->notFound();
            return;
        }

        [$class, $method] = $handler;
        (new $class())->{$method}($request, ...$params);
    }

    /**
     * Match a path against registered routes. Supports {param} segments,
     * e.g. "/users/{id}" matches "/users/5" and passes "5" to the handler.
     *
     * @return array{0: ?array{0: class-string, 1: string}, 1: array<string, string>}
     */
    private function match(string $method, string $path): array
    {
        $routes = $this->routes[$method] ?? [];

        if (isset($routes[$path])) {
            return [$routes[$path], []];
        }

        foreach ($routes as $route => $handler) {
            if (!str_contains($route, '{')) {
                continue;
            }

            $pattern = preg_replace('/\\\\\{(\w+)\\\\\}/', '(?P<$1>[^/]+)', preg_quote($route, '#'));

            if (preg_match('#^' . $pattern . '$#', $path, $matches)) {
                $params = array_filter($matches, is_string(...), ARRAY_FILTER_USE_KEY);

                return [$handler, $params];
            }
        }

        return [null, []];
    }

    private function normalize(string $path): string
    {
        return $path === '/' ? '/' : '/' . trim($path, '/');
    }
}
