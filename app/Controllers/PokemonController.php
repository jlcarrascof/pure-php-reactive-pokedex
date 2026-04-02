<?php
declare(strict_types=1);

namespace App\Controllers;

class PokemonController {
    
    // El método por defecto que se ejecutará al entrar a la ruta principal
    public function index(): void {
        echo "<h1>Welcome to the MVC Pokedex in Pure PHP!</h1>";
        echo "<p>The Front Controller and the Router are working perfectly.</p>";
    }
    
}