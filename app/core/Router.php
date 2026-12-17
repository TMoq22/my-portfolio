<?php
// core/Router.php

class Router
{
    private array $routes = [];

    public function get(string $path, callable $action): void
    {
        $this->routes[] = ['method' => 'GET', 'path' => $path, 'action' => $action];
    }

    public function post(string $path, callable $action): void
    {
        $this->routes[] = ['method' => 'POST', 'path' => $path, 'action' => $action];
    }


    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            $params = $this->match($route['path'], $path);
            if ($params !== null) {
                $action = $route['action'];
                $action(...$params);
                return;
            }
        }

        http_response_code(404);
        //require __DIR__ . '/../views/errors/404.php';
        render('errors','404', ['title'=> 'Page introuvable']);
    }

    private function match(string $routePath, string $path): ?array
    {
        $routeParts = explode('/', trim($routePath, '/'));
        $pathParts = explode('/', trim($path, '/'));

        if (count($routeParts) !== count($pathParts)) {
            return null;
        }

        $params = [];
        for ($i = 0; $i < count($routeParts); $i++) {
            if (str_starts_with($routeParts[$i], '{')) {
                $params[] = $pathParts[$i];
            } elseif ($routeParts[$i] !== $pathParts[$i]) {
                return null;
            }
        }
        return $params;
    }
}
