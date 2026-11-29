<?php

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        // 1. Construir la ruta de la vista
        $ruta = __DIR__ . '/../Views/' . $view . '.php';

        // 2. Comprobar que existe el archivo
        if (!is_file($ruta)) {
            throw new \RuntimeException("La vista no existe: " . $view);
        }

        // 3. Convertir los datos en variables
        extract($data, EXTR_SKIP);

        // 4. Cargar la vista mediante require
        require $ruta; 
    }
}
