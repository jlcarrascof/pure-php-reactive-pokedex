<?php
// 1. Requerimos los archivos manualmente (En la próxima sesión automatizaremos esto con Composer)
require_once __DIR__. '/../app/Core/Router.php';
require_once __DIR__. '/../app/Controllers/PokemonController.php';

// Importamos las clases a nuestro espacio de trabajo usando sus Namespaces
use App\Core\Router;
use App\Controllers\PokemonController;

// 2. Instanciamos nuestro cerebro de rutas
$router = new Router();

// 3. Registramos nuestro diccionario de rutas permitidas
// Le decimos: "Cuando un usuario entre a la raíz ('/'), ejecuta el método 'index' del PokemonController"
$router->get('/', [PokemonController::class, 'index']);

// 4. Capturamos la URL exacta y el Método HTTP que el usuario usó en su navegador
$uri = parse_url($_SERVER, PHP_URL_PATH);
$method = $_SERVER;

// 5. ¡Despachamos la petición!
$router->dispatch($uri, $method);