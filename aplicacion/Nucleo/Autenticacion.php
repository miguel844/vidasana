<?php

namespace Aplicacion\Nucleo;

class Autenticacion
{
    public static function estaAutenticado(): bool
    {
        return isset($_SESSION['usuario']['id_usuario']);
    }

    public static function obtenerUsuario(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }
}