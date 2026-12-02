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
        if (!isset($this->rutas[$metodo][$ruta])) {

            // Crear un array de métodos permitidos
            $metodosPermitidos = [];

            // Recorrer las rutas registradas
            foreach ($this->rutas as $metodoRegistrado => $rutasRegistradas) {

                if (isset($rutasRegistradas[$ruta])) {
                    $metodosPermitidos[] = $metodoRegistrado;
                }
            }

            // Comprobar si existen métodos permitidos
            // En ese caso devolver un error 405
            if (!empty($metodosPermitidos)) {

                http_response_code(405);

                header('Allow: ' . implode(', ', $metodosPermitidos));

                echo 'Método no permitido';

                return;
            }

            // Si no existe la ruta, devolver un error 404
            http_response_code(404);

            echo 'Página no encontrada';

            return;
        }

        // Recuperar la clase y el método del array
        $accion = $this->rutas[$metodo][$ruta];

        [$clase, $funcion] = $accion;

        // Crear una instancia del controlador
        $controlador = new $clase();

        // Ejecutar el método del controlador
        $controlador->$funcion();
    }
}
