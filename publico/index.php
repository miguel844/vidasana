<?php

use Aplicacion\Modelos\Usuario;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));

$dotenv->load();

$usuario = new Usuario();

$resultado = $usuario->obtenerUsuariosPorEmail(
    'nutricionista1@gmail.com'
);
/*
if ($resultado !== false) {
    echo $resultado['nombre'];
} else {
    echo 'Usuario no encontrado';
}
*/
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>VidaSana</title>

    <link rel="stylesheet" href="./css/app.css">
</head>

<body class="min-h-screen bg-background-primary flex items-center justify-center">

    <div class="bg-background-secondary p-10 rounded-2xl shadow-lg text-center">

        <h1 class="text-4xl font-bold text-primary">
            VidaSana
        </h1>

        <p class="text-slate-500 mt-3">
            Aplicación de gestión nutricional
        </p>

        <form action="index.php" method="post" class=" flex flex-col gap-5">

            <div>
                <label for="email" class="block mb-2 font-medium">
                    Correo electrónico
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="ejemplo@ejemplo.com"
                    class="w-full rounded-md border border-border bg-background-primary/50 px-4 py-3 focus:outline-none focus:ring">
            </div>

            <div>
                <label for="password" class="block mb-2 font-medium">
                    Contraseña
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Contraseña"
                    class="w-full rounded-md border border-border bg-background-primary/50 px-4 py-3 focus:outline-none focus:ring">
            </div>

            <button class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-primary/75 transition">
                Iniciar sesion
            </button>

        </form>



    </div>
</body>

</html>