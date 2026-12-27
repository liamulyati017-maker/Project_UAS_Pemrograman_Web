<?php

class Router
{
    private array $routes = [];

    public function get(string $path, array $action): void
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post(string $path, array $action): void
    {
        $this->routes['POST'][$path] = $action;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = (string) parse_url($uri, PHP_URL_PATH);
        if (BASE_URL !== '' && str_starts_with($path, BASE_URL)) {
            $path = substr($path, strlen(BASE_URL));
        }
        $path = '/' . trim($path, '/');
        $method = $method === 'HEAD' ? 'GET' : $method;

        foreach ($this->routes[$method] ?? [] as $route => [$class, $action]) {
            $pattern = '#^' . str_replace('{id}', '(\d+)', $route) . '$#';
            if (preg_match($pattern, $path, $matches)) {
                // Semua request POST wajib membawa token CSRF yang sah.
                if ($method === 'POST' && !hash_equals(csrf_token(), input($_POST, '_csrf'))) {
                    abort(400);
                }
                (new $class())->$action(...array_map('intval', array_slice($matches, 1)));
                return;
            }
        }
        abort(404);
    }
}
