<?php

use Aplicacion\Nucleo\Csrf;

?>
<header class="shrink-0 pl-2 py-4 flex justify-between items-center">

    <a href="<?= htmlspecialchars(url('/')) ?>" class="flex items-center">
        <img src="<?= htmlspecialchars(recurso('img/logo/logo.svg')) ?>" alt="Logo de la web">
        <h1 class="text-4xl font-bold text-principal mx-2">
            VidaSana
        </h1>
    </a>

    <?php if (isset($_SESSION['usuario'])): ?>

        <?php $datosUsuario = $_SESSION['usuario']; ?>

        <form action="<?= htmlspecialchars(url('/logout')) ?>" method="POST">

            <div class="flex items-center gap-2">

                <button
                    type="button"
                    id="tema"
                    aria-label="Cambiar tema"
                    class="p-2 rounded-md cursor-pointer text-texto-principal transition">
                    <i data-lucide="moon" class="w-5 h-5 block dark:hidden hover:text-blue-800"></i>

                    <i data-lucide="sun" class="w-5 h-5 hidden dark:block hover:text-amber-300"></i>
                </button>

                <div class="hidden md:flex py-2.75 px-2 border-x border-borde">
                    <?= htmlspecialchars($datosUsuario['nombre'] . ' ' . $datosUsuario['apellidos']) ?>
                </div>

                <form action="<?= htmlspecialchars(url('/logout')) ?>" method="POST">

                    <input type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars(Csrf::obtenerToken()) ?>">

                    <!-- Botón de cerrar sesión -->

                    <button
                        type="submit"
                        title="Cerrar sesión"
                        aria-label="Cerrar sesión"
                        class="text-red-500 cursor-pointer rounded-sm hover:bg-red-500 hover:text-white transition p-1">
                        <i data-lucide="log-out"></i>
                    </button>
                </form>

            </div>

        </form>

    <?php endif; ?>



</header>