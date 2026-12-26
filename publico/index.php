<?php

session_start();

use Aplicacion\Nucleo\Enrutador;
use Aplicacion\Controladores\ErrorControlador;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

// Crear el enrutador
$enrutador = new Enrutador();

// Registrar las rutas
require __DIR__ . '/../rutas/web.php';

// Obtener el método HTTP
$metodo = $_SERVER['REQUEST_METHOD'];

// Obtener la ruta sin parámetros de consulta
$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Obtener y normalizar el directorio base
$base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$base = rtrim($base, '/');
define('URL_BASE', $base);

// Eliminar el directorio base de la ruta
if ($base !== '' && ($ruta === $base || str_starts_with($ruta, $base . '/'))) {
    $ruta = substr($ruta, strlen($base));
}

// Normalizar la ruta solicitada
$ruta = rtrim($ruta, '/');

if ($ruta === '') {
    $ruta = '/';
}


// Ejecutar el enrutador
try {
    $enrutador->ejecutar($metodo, $ruta);

} catch (\Throwable $error) {

    // Registrar el error en el servidor
    error_log((string) $error);

    // Mostrar la página de error 500
    $errorControlador = new ErrorControlador();
    $errorControlador->mostrar(500);
}
