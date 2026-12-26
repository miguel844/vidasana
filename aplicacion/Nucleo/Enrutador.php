<?php

namespace Aplicacion\Nucleo;

use Aplicacion\Controladores\ErrorControlador;

class Enrutador
{
    private array $rutas = [];

    private function registrar(string $metodo, string $ruta, array $accion, bool $requiereAutenticacion, array $rolesPermitidos): void
    {
        $this->rutas[$metodo][$ruta] = [
            'accion' => $accion,
            'requiereAutenticacion' => $requiereAutenticacion,
            'rolesPermitidos' => $rolesPermitidos
        ];
    }

    public function get(string $ruta, array $accion, bool $requiereAutenticacion = true, array $rolesPermitidos = []): void
    {
        $this->registrar(
            'GET',
            $ruta,
            $accion,
            $requiereAutenticacion,
            $rolesPermitidos
        );
    }

    public function post(string $ruta, array $accion, bool $requiereAutenticacion = true, array $rolesPermitidos = []): void
    {
        $this->registrar(
            'POST',
            $ruta,
            $accion,
            $requiereAutenticacion,
            $rolesPermitidos
        );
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
            if (!empty($metodosPermitidos)) {

                header('Allow: ' . implode(', ', $metodosPermitidos));

                $errorControlador = new ErrorControlador();
                $errorControlador->mostrar(405);

                return;
            }

            // Si no existe la ruta, devolver un error 404
            $errorControlador = new ErrorControlador();
            $errorControlador->mostrar(404);

            return;
        }

        // Recuperar la configuración de la ruta
        $configuracionRuta = $this->rutas[$metodo][$ruta];

        // Comprobar la autenticación
        if ($configuracionRuta['requiereAutenticacion'] && !Autenticacion::estaAutenticado()) {
            header('Location: ' . url('/login'), true, 303);
            return;
        }

        // Comprobar la autorización
        if (!empty($configuracionRuta['rolesPermitidos']) && !Autorizacion::tieneAlgunRol($configuracionRuta['rolesPermitidos'])) {
            $errorControlador = new ErrorControlador();
            $errorControlador->mostrar(403);

            return;
        }

        // Comprobar el token CSRF
        if ($metodo === 'POST' && !Csrf::validarToken($_POST['csrf_token'] ?? null)) {
            $errorControlador = new ErrorControlador();
            $errorControlador->mostrar(403);

            return;
        }

        // Recuperar la clase y el método del controlador
        [$clase, $funcion] = $configuracionRuta['accion'];

        // Crear una instancia del controlador
        $controlador = new $clase();

        // Ejecutar el método del controlador
        $controlador->$funcion();
    }
}
