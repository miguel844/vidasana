<?php

namespace Aplicacion\Controladores;

use Aplicacion\Nucleo\Controlador;
use Aplicacion\Modelos\Usuario;

class AutenticacionControlador extends Controlador
{
    // 
    public function mostrarLogin(): void
    {
        $this->vista('autenticacion/login', [
            'titulo' => 'Iniciar sesión'
        ], 'publica');
    }

    //
    public function iniciarSesion(): void
    {
        // 1. Recuperar los datos
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // 2. Comprobar el tipo de datos
        if (!is_string($email) || !is_string($password)) {
            echo 'Datos no válidos';
            return;
        }

        $email = trim($email);

        // 3. Comprobar que los campos no estén vacíos
        if ($email === '' || $password === '') {
            echo 'Datos no válidos';
            return;
        }

        // 4. Validar el formato del correo electrónico
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo 'Email no válido';
            return;
        }

        // 5. Buscar al usuario en la base de datos
        $modeloUsuario = new Usuario();

        // Obtener el usuario por su email
        $usuario = $modeloUsuario->obtenerUsuariosPorEmail($email);

        // 6. Comprobar si existe el usuario
        if ($usuario === false) {
            echo 'Credenciales incorrectas';
            return;
        }

        // 7. Comprobar la contraseña
        if (!password_verify($password, $usuario['password_hash'])) {
            echo 'Credenciales incorrectas';
            return;
        }

        // 8. Comprobar si la cuenta está activa
        if (!(bool) $usuario['activo']) {
            echo 'Credenciales incorrectas';
            return;
        }

        // 9. Comprobación temporal
        echo 'Credenciales correctas';
    }
}
