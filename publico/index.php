<?php

use Aplicacion\Nucleo\Enrutador;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

// Crear el enrutador
$enrutador = new Enrutador();

// Registrar las rutas
require __DIR__ . '/../rutas/web.php';

// 1. Obtener el método HTTP
$metodo = $_SERVER['REQUEST_METHOD'];

// 2. Obtener la ruta sin parámetros de consulta
$ruta = $_SERVER['REQUEST_URI'];

// 3. Obtener y normalizar el directorio base
$base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$base = rtrim($base, '/');

// 4. Eliminar el directorio base de la ruta
if ($base !== '' && ($ruta === $base || str_starts_with($ruta, $base . '/'))) {
    $ruta = substr($ruta, strlen($base));
}

// 5. Normalizar la ruta solicitada
$ruta = rtrim($ruta, '/');

if ($ruta === '') {
    $ruta = '/';
}

// 6. Ejecutar el enrutador
$enrutador->ejecutar('GET', '/usuarios');
