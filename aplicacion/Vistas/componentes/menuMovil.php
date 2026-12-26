<?php

use Aplicacion\Nucleo\Autorizacion;

$configuracionMenu = require __DIR__ . '/../../../configuracion/menu.php';

?>

<nav class="fixed max-w-[622px] mx-auto bottom-4 inset-x-2 flex justify-between z-50 md:hidden gap-1 p-2 h-16
            bg-fondo-secundario border border-borde rounded-2xl shadow-lg">

    <?php foreach ($configuracionMenu as $opcion): ?>

        <?php if (!Autorizacion::tieneAlgunRol($opcion['roles'])) continue; ?>

        <a href="<?= htmlspecialchars(url($opcion['ruta'])) ?>"
            aria-label="<?= htmlspecialchars($opcion['nombre']) ?>"
            class="flex flex-1 items-center justify-center
                  min-w-0 py-3 rounded-lg transition-colors
                  <?= rutaActiva($opcion['ruta'])
                        ? 'bg-principal text-texto-invertido'
                        : 'text-principal' ?>">

            <i data-lucide="<?= htmlspecialchars($opcion['icono']) ?>"
                class="w-5 h-5"></i>

        </a>

    <?php endforeach; ?>


</nav>