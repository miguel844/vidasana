<?php

use Aplicacion\Nucleo\Enrutador;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

// Crear el enrutador
$enrutador = new Enrutador();

// Registrar las rutas
require __DIR__ . '/../rutas/web.php';

// Ejecutar una ruta de prueba
$enrutador->ejecutar('GET', '/usuarios');
