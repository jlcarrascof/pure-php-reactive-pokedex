<?php
declare(strict_types=1);

namespace App\Core;

class Router {
    // CORRECCIÓN 1: El arreglo ahora está inicializado con
    private array $routes =;

    public function get(string $path, array $callback): void {
        // CORRECCIÓN 2: Guardamos la ruta específicamente bajo el método 'GET'
        $this->routes[$path] = $callback;
    }

    public function post(string $path, array $callback): void {
        // CORRECCIÓN 2: Guardamos la ruta específicamente bajo el método 'POST'
        $this->routes[$path] = $callback;
    }

    public function dispatch(string $uri, string $method): void {
        $uri = strtok($uri, '?');
        $uri = rtrim($uri, '/')?: '/';

        if (isset($this->routes[$method][$uri])) {
            $controllerClass = $this->routes[$method][$uri];
            $action = $this->routes[$method][$uri][1];

            $controller = new $controllerClass();
            $controller->$action();
        } else {
            http_response_code(404);
            echo "<h1>Error 404</h1><p>El Pokémon que buscas no se encuentra en esta ruta.</p>";
        }
    }
}