<?php

use Aplicacion\Controladores\UsuarioControlador;
use Aplicacion\Controladores\AutenticacionControlador;
use Aplicacion\Controladores\PanelControlador;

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

// Cerrar sesión
$enrutador->post('/logout', [
    AutenticacionControlador::class,
    'cerrarSesion'
]);

// Panel principal
$enrutador->get('/panel', [
    PanelControlador::class,
    'index'
]);

// Listado de usuarios
$enrutador->get('/usuarios', [
    UsuarioControlador::class,
    'listar'
]);
