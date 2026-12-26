<?php

namespace Aplicacion\Nucleo;

use Aplicacion\Modelos\Rol;

class Autorizacion
{
    private static ?array $rolesEfectivos = null;

    public static function obtenerRol(): ?string
    {
        $usuario = Autenticacion::obtenerUsuario();

        return $usuario['rol'] ?? null;
    }

    public static function obtenerRolesEfectivos(): array
    {
        $usuario = Autenticacion::obtenerUsuario();

        if (!isset($usuario['id_rol'])) {
            return [];
        }

        // Reutilizar los roles si ya se han consultado
        if (self::$rolesEfectivos !== null) {
            return self::$rolesEfectivos;
        }

        $idRol = (int) $usuario['id_rol'];

        $modeloRol = new Rol();

        $roles = [];
        $rolesVisitados = [];

        while ($idRol !== null) {

            // Evitar ciclos
            if (isset($rolesVisitados[$idRol])) {
                return self::$rolesEfectivos = [];
            }

            $rolesVisitados[$idRol] = true;

            $rol = $modeloRol->obtenerPorId($idRol);

            if ($rol === false) {
                return self::$rolesEfectivos = [];
            }

            $roles[] = $rol['nombre'];

            $idRol = $rol['id_rol_padre'] !== null
                ? (int) $rol['id_rol_padre']
                : null;
        }

        // Guardar los roles para esta petición
        self::$rolesEfectivos = $roles;

        return self::$rolesEfectivos;
    }

    public static function tieneAlgunRol(array $rolesPermitidos): bool
    {
        $rolesEfectivos = self::obtenerRolesEfectivos();

        foreach ($rolesPermitidos as $rolPermitido) {

            if (in_array($rolPermitido, $rolesEfectivos, true)) {
                return true;
            }
        }

        return false;
    }
}