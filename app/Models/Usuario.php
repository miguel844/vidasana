<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Usuario
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT id_usuario, id_rol, nombre, apellidos,email,activo FROM USUARIOS";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT id_usuario, id_rol, nombre, apellidos,email,activo FROM USUARIOS WHERE id_usuario=:id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    public function obtenerPorEmail(string $email): array|false
    {
        $sql = "SELECT id_usuario, id_rol, nombre, apellidos,email,activo,password_hash FROM USUARIOS WHERE email=:email";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'email' => $email
        ]);

        return $stmt->fetch();
    }
}
