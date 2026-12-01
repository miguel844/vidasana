<?php

use Aplicacion\Controladores\UsuarioControlador;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));

$dotenv->load();

$controlador = new UsuarioControlador();

$controlador->listar();