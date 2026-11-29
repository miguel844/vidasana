<?php

use App\Core\Database;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));

$dotenv->load();

$config = require __DIR__ . '/../config/database.php';

$db = Database::getConnection();

$sql = "SELECT * FROM USUARIOS"; // Escribe la consulta SQL

$stmt = $db->query($sql);

$usuarios = $stmt->fetchAll(); // Recupera todos los resultados

echo '<pre>';
print_r($usuarios);
echo '</pre>';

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

<body class="min-h-screen bg-slate-100 flex items-center justify-center">

    <div class="bg-white p-10 rounded-2xl shadow-lg text-center">

        <h1 class="text-4xl font-bold text-primary">
            VidaSana
        </h1>

        <p class="text-slate-500 mt-3">
            Aplicación de gestión nutricional
        </p>

        <button class="bg-primary text-white px-6 py-3 mt-6
            rounded-lg hover:bg-primary/90 transition">
            Comenzar
        </button>

        <div class="mt-6 text-left text-sm text-slate-600">
            
            <p>Aplicación: <?= $_ENV['APP_NAME'] ?></p>
            <p>Base de datos: <?= $_ENV['DB_DATABASE'] ?></p>
            <p>Servidor: <?= $_ENV['DB_HOST'] ?></p>
            <p>Puerto: <?= $_ENV['DB_PORT'] ?></p>
            <p>Codificación: <?= $_ENV['DB_CHARSET'] ?></p>
            
        </div>
    </div>
</body>

</html>