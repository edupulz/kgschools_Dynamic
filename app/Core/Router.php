<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int, array{method: string, pattern: string, handler: callable|array, middleware: array}> */
    private array $routes = [];

    /** @var array<string, string> */
    private array $redirects = [];

    /** @var callable|array|null */
    private mixed $notFoundHandler = null;

    public function get(string $path, callable|array $handler, array $middleware = []): self
    {
        return $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post(string $path, callable|array $handler, array $middleware = []): self
    {
        return $this->addRoute('POST', $path, $handler, $middleware);
    }

    public function redirect301(string $fromPath, string $toPath): self
    {
        $this->redirects[$this->normalizePath($fromPath)] = $toPath;
        return $this;
    }

    public function setNotFound(callable|array $handler): self
    {
        $this->notFoundHandler = $handler;
        return $this;
    }

    public function dispatch(string $method, string $uri): mixed
    {
        $path = $this->normalizePath((string) parse_url($uri, PHP_URL_PATH));
        $method = strtoupper($method);

        if ($method === 'GET' && isset($this->redirects[$path])) {
            redirect($this->redirects[$path], 301);
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                foreach ($route['middleware'] as $middleware) {
                    $result = $middleware();
                    if ($result === false) {
                        return null;
                    }
                }

                return $this->invokeHandler($route['handler'], $params);
            }
        }

        http_response_code(404);
        if ($this->notFoundHandler !== null) {
            return $this->invokeHandler($this->notFoundHandler, []);
        }

        echo '404 Not Found';
        return null;
    }

    private function addRoute(string $method, string $path, callable|array $handler, array $middleware): self
    {
        $normalized = $this->normalizePath($path);
        $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $normalized);
        $pattern = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler,
            'middleware' => $middleware,
        ];

        return $this;
    }

    private function normalizePath(string $path): string
    {
        $trimmed = '/' . trim($path, '/');
        return $trimmed === '//' ? '/' : $trimmed;
    }

    private function invokeHandler(callable|array $handler, array $params): mixed
    {
        if (is_array($handler) && count($handler) === 2 && is_string($handler[0])) {
            $controller = new $handler[0]();
            return $controller->{$handler[1]}(...array_values($params));
        }

        return $handler(...array_values($params));
    }
}
