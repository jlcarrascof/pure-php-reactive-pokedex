<?php
require_once __DIR__. '/../app/Core/Router.php';
require_once __DIR__. '/../app/Controllers/PokemonController.php';

use App\Core\Router;
use App\Controllers\PokemonController;

$router = new Router();

$router->get('/', [PokemonController::class, 'index']);

// CORRECCIÓN 3: Se especifican las llaves correctas de $_SERVER
$uri = parse_url($_SERVER, PHP_URL_PATH);
$method = $_SERVER;

$router->dispatch($uri, $method);