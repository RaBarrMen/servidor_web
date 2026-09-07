<?php
class Router {
    private array $routes = [];

    public function add(string $method, string $path, callable $handler, array $middlewares = []): void {
        $this->routes[] = compact('method', 'path', 'handler', 'middlewares');
    }

    public function dispatch(string $method, string $uri): void {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        // Ajusta base path cuando entras por /api/public/...
        $basePath = '/api/public';
        if (str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
        }

        $uri = '/' . trim($path, '/');
        if ($uri === '') {
            $uri = '/';
        }

        foreach ($this->routes as $route) {
            if (strtoupper($route['method']) !== strtoupper($method)) {
                continue;
            }

            $pattern = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $route['path']);

            if (preg_match('#^' . $pattern . '$#', $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                foreach ($route['middlewares'] as $middleware) {
                    $result = $middleware();
                    if ($result === false) {
                        return; // middleware ya respondió (ej. 401)
                    }
                }

                if (!empty($params)) {
                    call_user_func($route['handler'], $params);
                } else {
                    call_user_func($route['handler']);
                }
                return;
            }
        }

        http_response_code(404);
        echo json_encode(['error' => 'Recurso no encontrado']);
    }
}