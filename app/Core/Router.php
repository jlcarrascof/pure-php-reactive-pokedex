<?php
declare(strict_types=1);

namespace App\Core;

class Router {
    // Aquí guardaremos nuestro diccionario de rutas permitidas
    private array $routes = [];

    // Método para registrar URLs a las que se accede normalmente (links, escribir en el navegador)
    public function get(string $path, array $callback): void {
        $this->routes[$path] = $callback;
    }

    // Método para registrar URLs a las que se accede enviando un formulario (seguridad)
    public function post(string $path, array $callback): void {
        $this->routes[$path] = $callback;
    }

    // El motor principal: lee la URL del usuario y ejecuta el código correspondiente
    public function dispatch(string $uri, string $method): void {
        // Limpiamos la URI: quitamos variables extras (ej:?page=2) y barras diagonales finales
        $uri = strtok($uri, '?');
        $uri = rtrim($uri, '/')?: '/';

        // Verificamos si la ruta exacta y el método HTTP existen en nuestro diccionario
        if (isset($this->routes[$method][$uri])) {
            
            // Extraemos el nombre de la clase Controlador y el método a ejecutar
            $controllerClass = $this->routes[$method][$uri];
            $action = $this->routes[$method][$uri][1];

            // Instanciamos el Controlador y ejecutamos su método dinámicamente
            $controller = new $controllerClass();
            $controller->$action();
            
        } else {
            // Si el usuario inventó una ruta que no existe, enviamos un Error 404
            http_response_code(404);
            echo "<h1>Error 404</h1><p>El Pokémon que buscas no se encuentra en esta ruta.</p>";
        }
    }
}