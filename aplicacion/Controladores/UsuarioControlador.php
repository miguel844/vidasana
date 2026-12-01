<?php

namespace Aplicacion\Controladores;


use Aplicacion\Nucleo\Controlador;
use Aplicacion\Modelos\Usuario;

class UsuarioControlador extends Controlador
{
    public function listar(): void
    {
        // 1. Crear una instancia del modelo Usuario
        $usuario = new Usuario();

        // 2. Recuperar todos los usuarios
        $usuarios = $usuario->obtenerUsuarios();

        // 3. Cargar la vista pasando los usuarios
        $this->vista('usuarios/index', [
            'titulo' => 'Gestión de usuarios',
            'usuarios' => $usuarios
        ]);
    }
}
