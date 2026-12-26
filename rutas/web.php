<?php

use Aplicacion\Controladores\UsuarioControlador;
use Aplicacion\Controladores\AutenticacionControlador;
use Aplicacion\Controladores\PanelControlador;

// RUTAS PÚBLICAS

// Página inicial
$enrutador->get('/', [
    AutenticacionControlador::class,
    'mostrarLogin'
], false);

// Mostrar formulario de inicio de sesión
$enrutador->get('/login', [
    AutenticacionControlador::class,
    'mostrarLogin'
], false);

// Autenticar inicio de sesión mediante POST
$enrutador->post('/login', [
    AutenticacionControlador::class,
    'iniciarSesion'
], false);


// RUTAS PRIVADAS

// Cerrar sesión
$enrutador->post('/logout', [
    AutenticacionControlador::class,
    'cerrarSesion'
], true);

// Panel principal
$enrutador->get('/panel', [
    PanelControlador::class,
    'index'
], true);

// Listado de usuarios
$enrutador->get('/usuarios', [
    UsuarioControlador::class,
    'listar'
], true, ['ADMIN']);