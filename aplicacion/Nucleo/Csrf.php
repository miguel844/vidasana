<?php

namespace Aplicacion\Nucleo;

class Csrf
{
    public static function obtenerToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function validarToken(mixed $token): bool
    {
        $tokenSesion = $_SESSION['csrf_token'] ?? null;

        if (
            !is_string($token)
            || !is_string($tokenSesion)
            || $tokenSesion === ''
        ) {
            return false;
        }

        return hash_equals($tokenSesion, $token);
    }
}