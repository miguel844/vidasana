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