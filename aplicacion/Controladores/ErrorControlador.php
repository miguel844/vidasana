<?php

namespace Aplicacion\Controladores;

use Aplicacion\Nucleo\Controlador;
use Aplicacion\Nucleo\Autenticacion;

class ErrorControlador extends Controlador
{
    public function mostrar(int $codigo): void
    {
        $errores = [
            403 => [
                'titulo' => 'Acceso denegado',
                'mensaje' => 'No tienes permisos para acceder a este apartado.',
                'icono' => 'shield-exclamation-point'
            ],
            404 => [
                'titulo' => 'Página no encontrada',
                'mensaje' => 'La página que estás buscando no existe.',
                'icono' => 'file-search'
            ],
            405 => [
                'titulo' => 'Método no permitido',
                'mensaje' => 'No se permite realizar esta operación.',
                'icono' => 'circle-exclamation-point'
            ],
            500 => [
                'titulo' => 'Error interno del servidor',
                'mensaje' => 'Ha ocurrido un error inesperado. Inténtalo más tarde.',
                'icono' => 'server-crash'
            ]
        ];

        // Comprobar que el código de error está definido
        if (!isset($errores[$codigo])) {
            $codigo = 500;
        }

        // Recuperar los datos del error
        $error = $errores[$codigo];

        // Establecer el código de respuesta HTTP
        http_response_code($codigo);

        // Determinar la ruta de regreso
        $rutaInicio = Autenticacion::estaAutenticado()
            ? '/panel'
            : '/login';

        // Cargar la vista
        $this->vista('errores/index', [
            'titulo' => $error['titulo'],
            'codigo' => $codigo,
            'mensaje' => $error['mensaje'],
            'icono' => $error['icono'],
            'rutaInicio' => $rutaInicio
        ], 'publica');
    }
}