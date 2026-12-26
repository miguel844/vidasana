<?php

namespace Aplicacion\Controladores;

use Aplicacion\Nucleo\Controlador;
use Aplicacion\Modelos\Usuario;

class AutenticacionControlador extends Controlador
{
    // Método para la vista del login
    public function mostrarLogin(): void
    {
        $this->vista('autenticacion/login', [
            'titulo' => 'Iniciar sesión'
        ], 'publica');
    }

    // Método para validar e iniciar sesion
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

        // 9. Regenerar el identificador de sesión
        session_regenerate_id(true);

        // 10. Almacenar los datos del usuario en la sesión
        $_SESSION['usuario'] = [
            'id_usuario' => $usuario['id_usuario'],
            'id_rol' => $usuario['id_rol'],
            'nombre' => $usuario['nombre'],
            'apellidos' => $usuario['apellidos'],
            'email' => $usuario['email'],
            'rol' => $usuario['rol']
        ];

        // 11. Comprobación temporal
        $this->redirigir('/panel');
    }

    // Método que se usa para cerrar sesion
    public function cerrarSesion(): void
    {
        // 1. Eliminar las variables de la sesión
        session_unset();
        // 2. Destruir la sesión
        session_destroy();
        // 3. Redirigir al formulario de inicio de sesión
        $this->redirigir('/login');
    }
}
