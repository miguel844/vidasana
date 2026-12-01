<?php

namespace Aplicacion\Nucleo;

abstract class Controlador
{
    protected function vista(string $vista, array $datos = []): void
{
    $ruta = __DIR__ . '/../Vistas/' . $vista . '.php';

    if (!is_file($ruta)) {
        throw new \RuntimeException(
            "La vista no existe: " . $vista
        );
    }

    extract($datos, EXTR_SKIP);

    // 1. Iniciar la captura de salida
    ob_start();

    // 2. Cargar la vista
    require $ruta;
    
    // 3. Guardar la salida en $contenido
    $contenido = ob_get_clean();
    
    // 4. Cargar la plantilla principal
    $rutaPlantilla = __DIR__ . '/../Vistas/plantillas/principal.php';
    require $rutaPlantilla;

}
}
