<?php
require_once __DIR__. '/../app/Core/Router.php';
require_once __DIR__. '/../app/Controllers/PokemonController.php';

use App\Core\Router;
use App\Controllers\PokemonController;

$router = new Router();

// Usamos array() en lugar de corchetes para registrar la ruta
$router->get('/', array(PokemonController::class, 'index'));

// ATENCIÓN: Asegúrate de poner corchetes rodeando REQUEST_URI y REQUEST_METHOD
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);