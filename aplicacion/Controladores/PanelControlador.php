<?php

namespace Aplicacion\Controladores;


use Aplicacion\Nucleo\Controlador;

class PanelControlador extends Controlador
{
    // 
    public function index(): void
    {
        
        $this->vista('panel/index', [
            'titulo' => 'Panel principal'
        ], 'principal');
    }
}