<?php

use Aplicacion\Controladores\UsuarioControlador;
use Aplicacion\Controladores\AutenticacionControlador;

// Página iniccial
$enrutador->get('/', [
    AutenticacionControlador::class,
    'mostrarLogin'
]);

// Inicio de sesión
$enrutador->get('/login', [
    AutenticacionControlador::class,
    'mostrarLogin'
]);

// Autenticar inicio de sesion mediante POST
$enrutador->post('/login', [
    AutenticacionControlador::class,
    'iniciarSesion'
]);

// Listado de usuarios
$enrutador->get('/usuarios', [
    UsuarioControlador::class,
    'listar'
]);
