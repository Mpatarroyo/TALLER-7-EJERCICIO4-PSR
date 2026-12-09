<?php

use Controllers\PeliculaController;
use Views\VistaPelicula;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\", "/", $class) . ".php";
    $path = 'src/' . $path;
    require $path;
});

$vista = new VistaPelicula();
$controller = new PeliculaController($vista);

echo $controller->mostrarPeliculas();
