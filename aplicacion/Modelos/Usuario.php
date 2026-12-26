<?php

namespace Aplicacion\Modelos;

use Aplicacion\Nucleo\BaseDatos;
use PDO;

class Usuario
{
    private PDO $db;

    public function __construct()
    {
        $this->db = BaseDatos::conectar();
    }

    public function obtenerUsuarios(): array
    {
        $sql = "SELECT id_usuario, id_rol, nombre, apellidos,email,activo
        FROM USUARIOS";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function obtenerUsuariosPorId(int $id): array|false
    {
        $sql = "SELECT id_usuario, id_rol, nombre, apellidos,email,activo
                FROM USUARIOS
                WHERE id_usuario=:id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    public function obtenerUsuariosPorEmail(string $email): array|false
    {
        $sql = "SELECT u.*, r.nombre AS rol
                FROM USUARIOS u
                INNER JOIN ROLES r ON u.id_rol = r.id_rol
                WHERE u.email = :email
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'email' => $email
        ]);

        return $stmt->fetch();
    }
}
