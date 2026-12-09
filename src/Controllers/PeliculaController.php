<?php

namespace Controllers;

use Models\Pelicula;
use Views\VistaPelicula;

class PeliculaController
{
    private VistaPelicula $vista;

    public function __construct(VistaPelicula $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarPeliculas()
    {
        $peli1 = new Pelicula("El señor de los anillos", "Fantasía y Aventura", 4.5, "PG-13");
        $peli1->agregarCalificacion(4);
        $peli1->agregarCalificacion(4);
        $peli1->agregarCalificacion(5);


        $peli2 = new Pelicula("The Batman", "Acción", 3.9, "PG-13");
        $peli2->agregarCalificacion(3);
        $peli2->agregarCalificacion(2);

        $peliculas = [$peli1, $peli2];

        return $this->vista->mostrarCatalogo($peliculas);
    }
}
