<?php

use Aplicacion\Controladores\UsuarioControlador;

$enrutador->get('/', [
    UsuarioControlador::class,
    'listar'
]);


$enrutador->get('/usuarios', [
    UsuarioControlador::class,
    'listar'
]);
