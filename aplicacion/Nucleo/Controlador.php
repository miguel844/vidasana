<?php

namespace Aplicacion\Nucleo;

abstract class Controlador
{
    protected function view(string $view, array $data = []): void
    {
        // Ruta de la vista
        $rute = __DIR__ . '/../Views/' . $view . '.php';

        // Comprobar que existe el archivo
        if (!is_file($rute)) {
            throw new \RuntimeException("La vista no existe: " . $view);
        }

        // Convertir los datos en variables
        extract($data, EXTR_SKIP);

        // Cargar la vista
        require $rute; 
    }
}
