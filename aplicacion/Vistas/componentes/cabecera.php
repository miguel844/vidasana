<header class="px-4 py-4 flex justify-between items-center">

  
        <a href="http://localhost/vidasana/publico/" class="flex items-center">

            <img src="<?= htmlspecialchars(recurso('img/logo/logo.svg')) ?>" alt="Logo de la web">
            <h1 class="text-4xl font-bold text-principal mx-2">
                VidaSana
            </h1>
        </a>
    

    <?php if (isset($_SESSION['usuario'])): ?>

        <?php $datosUsuario = $_SESSION['usuario']; ?>

        <form action="<?= htmlspecialchars(url('/logout')) ?>" method="POST">

            <div class="flex items-center gap-2">

                <div class="cursor-pointer p-1">
                    <i data-lucide="sun"></i>
                </div>

                <span class="hidden md:flex px-2 border-x border-texto">
                    <?= htmlspecialchars($datosUsuario['nombre'] . ' ' . $datosUsuario['apellidos']) ?>
                    
                </span>

                <button
                    type="submit"
                    title="Cerrar sesión"
                    aria-label="Cerrar sesión"
                    class="text-red-400 cursor-pointer rounded-sm hover:bg-red-400 hover:text-fondo-primario transition p-1">
                    <i data-lucide="log-out"></i>
                </button>

            </div>

        </form>

    <?php endif; ?>



</header>