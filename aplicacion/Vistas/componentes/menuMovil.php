<?php

$configuracionMenu = require __DIR__ . '/../../Configuracion/menu.php';

$rol = $_SESSION['usuario']['rol'] ?? '';

?>

<nav class="fixed bottom-4 inset-x-2 flex justify-between z-50 md:hidden gap-1 p-2 h-16
            bg-fondo-secundario border border-borde rounded-2xl shadow-lg">

    <?php foreach ($configuracionMenu as $opcion): ?>

        <?php if (!in_array($rol, $opcion['roles'], true)) continue; ?>

        <a href="<?= htmlspecialchars(url($opcion['ruta'])) ?>"
            aria-label="<?= htmlspecialchars($opcion['nombre']) ?>"
            class="flex flex-1 items-center justify-center
                  min-w-0 py-3 rounded-lg transition-colors
                  <?= rutaActiva($opcion['ruta'])
                        ? 'bg-principal text-texto-invertido'
                        : 'text-principal hover:bg-principal-muy-claro' ?>">

            <i data-lucide="<?= htmlspecialchars($opcion['icono']) ?>"
                class="w-5 h-5"></i>

        </a>

    <?php endforeach; ?>


</nav>