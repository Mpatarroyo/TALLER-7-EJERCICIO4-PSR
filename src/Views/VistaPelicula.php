<?php

namespace Views;

class VistaPelicula
{
    public function mostrarCatalogo(array $peliculas)
    {
        $resultado = "<h2 style='color: green;'>Catálogo de películas</h2>";

        foreach ($peliculas as $pelicula) {
            $duracionMinutos = $pelicula->convertirHorasAMinutos($pelicula->getDuracionHoras());
            $promedio = number_format($pelicula->calcularPromedio(), 1);

            $resultado .= "<p><strong>" . $pelicula->getTitulo() . "</strong><br>"
                . "Género: " . $pelicula->getGenero() . "<br>"
                . "Duración: " . $duracionMinutos . " min<br>"
                . "Clasificación: " . $pelicula->getClasificacion() . "<br>"
                . "Promedio: " . $promedio . " " . $pelicula->recomendacion()
                . "</p>";
        }

        $resultado .= "<p><strong>Total de películas registradas:</strong> " . count($peliculas) . "</p>";

        return $resultado;
    }
}