<?php

namespace Models;

class Pelicula
{
    private $titulo;
    private $genero;
    private $duracionHoras;
    private $clasificacion;
    private $calificaciones = [];

    public function __construct(string $titulo, string $genero, float $duracionHoras, string $clasificacion)
    {
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->duracionHoras = $duracionHoras;
        $this->clasificacion = $clasificacion;
    }
    public function agregarCalificacion(int $calificacion)
    {
        if ($calificacion >= 1 && $calificacion <= 5) {
            $this->calificaciones[] = $calificacion;
        }
    }

    public function calcularPromedio()
    {
        $cantidad = count($this->calificaciones);
        if ($cantidad === 0) {
            return 0;
        }
        $suma = 0;
        foreach ($this->calificaciones as $nota) {
            $suma += $nota;
        }
        return $suma / $cantidad;
    }

    public function convertirHorasAMinutos(float $horas)
    {
        return (int) round($horas * 60);
    }

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function getGenero()
    {
        return $this->genero;
    }

    public function getDuracionHoras()
    {
        return $this->duracionHoras;
    }

    public function getClasificacion()
    {
        return $this->clasificacion;
    }

    public function setTitulo(string $titulo)
    {
        $this->titulo = $titulo;
    }

    public function setGenero(string $genero)
    {
        $this->genero = $genero;
    }

    public function setDuracionHoras(float $duracionHoras)
    {
        $this->duracionHoras = $duracionHoras;
    }

    public function setClasificacion(string $clasificacion)
    {
        $this->clasificacion = $clasificacion;
    }

    public function recomendacion(){
   if ($this->calcularPromedio() >= 4.2) {
    return "<span style='color: green;'>Película recomendada</span>";
} else {
    return "<span style='color: red;'>Película no recomendada</span>";
}
    }

}
