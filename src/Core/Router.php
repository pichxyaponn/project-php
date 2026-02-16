<?php

namespace Core;

class Router
{
    protected array $routes = [];

    public function add($method, $uri, $controller)
    {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller
        ];
    }

    public function get($uri, $controller)
    {
        $this->add('GET', $uri, $controller);
    }

    public function post($uri, $controller)
    {
        $this->add('POST', $uri, $controller);
    }

    public function dispatch($uri, $method)
    {
        $uriPath = parse_url($uri, PHP_URL_PATH);
        
        foreach ($this->routes as $route) {
            if ($route['uri'] === $uriPath && $route['method'] === strtoupper($method)) {
                $controllerParts = explode('@', $route['controller']);
                $controllerName = "Controllers\\" . $controllerParts[0];
                $actionName = $controllerParts[1];
                
                $controller = new $controllerName();
                return $controller->$actionName();
            }
        }

        // Dynamic Route: Check if a view file exists for the URI
        $viewName = trim($uriPath, '/');
        if ($viewName === '') {
            $viewName = 'home';
        }

        if (file_exists(__DIR__ . "/../Views/pages/{$viewName}.php")) {
             return View::render($viewName);
        }
        
        // Handle 404
        http_response_code(404);
        require_once __DIR__ . '/../Views/pages/404.php'; 
    }
}
