<?php

namespace Aplicacion\Modelos;

use Aplicacion\Nucleo\BaseDatos;
use PDO;

class Rol
{
    private PDO $db;

    public function __construct()
    {
        $this->db = BaseDatos::conectar();
    }

    public function obtenerPorId(int $idRol): array|false
    {
        $sql = "SELECT id_rol, nombre, id_rol_padre
                FROM roles
                WHERE id_rol = :id_rol";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_rol' => $idRol
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}