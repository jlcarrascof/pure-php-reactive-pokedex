<?php
declare(strict_types=1);

namespace App\Core;

class Router {
    private array $routes;

    public function __construct() {
        $this->routes = array();
    }

    public function get(string $path, array $callback): void {
        // ATENCIÓN: Asegúrate de que haya corchetes alrededor de 'GET' y de $path
        $this->routes[ 'GET' ][ $path ] = $callback;
    }

    public function post(string $path, array $callback): void {
        // ATENCIÓN: Asegúrate de que haya corchetes alrededor de 'POST' y de $path
        $this->routes[ 'POST' ][ $path ] = $callback;
    }

    public function dispatch(string $uri, string $method): void {
        $uri = strtok($uri, '?');
        $uri = rtrim($uri, '/')?: '/';

        // ATENCIÓN: Asegúrate de que haya corchetes alrededor de $method, $uri, el 0 y el 1
        if (isset($this->routes[ $method ][ $uri ])) {
            $controllerClass = $this->routes[ $method ][ $uri ][ 0 ];
            $action = $this->routes[ $method ][ $uri ][ 1 ];

            $controller = new $controllerClass();
            $controller->$action();
        } else {
            http_response_code(404);
            echo "<h1>Error 404</h1><p>El Pokémon que buscas no se encuentra en esta ruta.</p>";
        }
    }
}