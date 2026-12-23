<header class="bg-background-secondary px-4 py-4 flex justify-between items-center">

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

                <button
                    type="submit"
                    title="Modo oscúro"
                    aria-label="Modo oscúro"
                    class="cursor-pointer transition">
                    <i data-lucide="moon" class="w-5 h-5"></i>
                </button>

                <span class="hidden md:flex px-2 border-x border-text-secondary">
                    <?= htmlspecialchars($datosUsuario['nombre']) ?>
                    <br>
                    <?= htmlspecialchars($datosUsuario['apellidos']) ?>
                </span>

                <button
                    type="submit"
                    title="Cerrar sesión"
                    aria-label="Cerrar sesión"
                    class="text-red-500 cursor-pointer rounded-xs hover:bg-red-400 hover:text-white transition">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                </button>

            </div>

        </form>

    <?php endif; ?>



</header>