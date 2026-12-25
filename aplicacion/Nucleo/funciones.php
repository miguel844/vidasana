<?php

function url(string $ruta = ''): string
{
    return URL_BASE . '/' . ltrim($ruta, '/');
}

function recurso(string $ruta): string
{
    // Devolver la URL del recurso utilizando url()
    return url($ruta);
    
}

function rutaActiva(string $ruta): bool
{
    $rutaActual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $rutaMenu = parse_url(url($ruta), PHP_URL_PATH);

    $rutaActual = rtrim($rutaActual, '/');
    $rutaMenu = rtrim($rutaMenu, '/');

    return $rutaActual === $rutaMenu
        || str_starts_with($rutaActual, $rutaMenu . '/');
}