<?php

namespace Aplicacion\Nucleo;

class Enrutador
{
    private array $rutas = [];

    private function registrar(
        string $metodo,
        string $ruta,
        array $accion
    ): void {
        $this->rutas[$metodo][$ruta] = $accion;
    }

    public function get(string $ruta, array $accion): void
    {
        // Registrar una ruta GET
        $this->registrar('GET', $ruta, $accion);
    }

    public function post(string $ruta, array $accion): void
    {
        // Registrar una ruta POST
        $this->registrar('POST', $ruta, $accion);
    }
    
    public function ejecutar(string $metodo, string $ruta): void
    {
        // 1. Comprobar si existe la ruta
        // Si no existe, devolver un error 404
        if (!isset($this->rutas[$metodo][$ruta])) {
            http_response_code(404);

            echo 'Página no encontrada';

            return;
        }

        // 2. Recuperar la clase y el método del array
        $accion = $this->rutas[$metodo][$ruta];

        [$clase, $funcion] = $accion;

        // 3. Crear una instancia del controlador
        $controlador = new $clase();

        // 4. Ejecutar el método del controlador
        $controlador->$funcion();
    }
}
