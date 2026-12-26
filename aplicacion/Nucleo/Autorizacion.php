<?php

namespace Aplicacion\Nucleo;

class Autorizacion
{
    public static function obtenerRol(): ?string
    {
        $usuario = Autenticacion::obtenerUsuario();

        return $usuario['rol'] ?? null;
    }

    public static function tieneAlgunRol(array $rolesPermitidos): bool
    {
        if (!Autenticacion::estaAutenticado()) {
            return false;
        }

        return in_array(self::obtenerRol(), $rolesPermitidos, true);
    }
}