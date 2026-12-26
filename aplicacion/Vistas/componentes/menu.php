<?php

use Aplicacion\Nucleo\Autorizacion;

$configuracionMenu = require __DIR__ . '/../../../configuracion/menu.php';

?>

<aside class="hidden md:flex">
    <nav class="w-full flex flex-col gap-1 pr-2">

        <?php foreach ($configuracionMenu as $opcion): ?>

            <?php if (!Autorizacion::tieneAlgunRol($opcion['roles'])) continue; ?>

            <a href="<?= htmlspecialchars(url($opcion['ruta'])) ?>"
               aria-label="Ir a <?= htmlspecialchars($opcion['nombre']) ?>"
               class="flex items-center gap-3 px-4 py-2 rounded-md border-2 border-transparent hover:border-principal transition-colors
                      <?= rutaActiva($opcion['ruta']) ? 'bg-principal text-texto-invertido' : 'text-principal' ?>">

                <i data-lucide="<?= htmlspecialchars($opcion['icono']) ?>" class="w-5 h-5"></i>

                <span class="font-bold">
                    <?= htmlspecialchars($opcion['nombre']) ?>
                </span>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>