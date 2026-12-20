<header class="bg-white px-4 py-4 flex justify-between items-center">

    <div class="flex items-center">
        <img src="<?= htmlspecialchars(recurso('img/logo/logo.svg')) ?>" alt="Logo de la web">
        <h1 class="text-4xl font-bold text-primary mx-2">
            VidaSana
        </h1>
    </div>

    <?php if (isset($_SESSION['usuario'])): ?>

        <?php $datosUsuario = $_SESSION['usuario']; ?>

        <form action="<?= htmlspecialchars(url('/logout')) ?>" method="POST">

            <div class="flex items-center gap-2">

                <span class="hidden md:flex">
                    <?= htmlspecialchars($datosUsuario['nombre'] . ' ' . $datosUsuario['apellidos']) ?>
                </span>

                <button
                    type="submit"
                    title="Cerrar sesión"
                    aria-label="Cerrar sesión"
                    class="text-red-500 cursor-pointer rounded-md p-1 hover:bg-red-400 hover:text-white transition">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                </button>

            </div>

        </form>

    <?php endif; ?>



</header>