<?php

use Aplicacion\Nucleo\Csrf;

?>
<div class="md:w-md w-xs bg-fondo-secundario p-10 rounded-2xl text-center border border-borde mx-2">

    <div class="flex items-center justify-center">
        <img src="<?= htmlspecialchars(recurso('img/logo/logo.svg')) ?>" alt="Logo de la web">
        <h1 class="text-4xl font-bold text-principal ml-2">
            VidaSana
        </h1>
    </div

        <p class="text-slate-500 mt-3">
    Aplicación de gestión nutricional
    </p>

    <?php if (!empty($error)): ?>

        <div class="flex items-center gap-2 p-3 my-2 rounded-md border border-error bg-error/20 text-error">

            <i data-lucide="circle-exclamation-point"
                class="w-5 h-5 shrink-0"></i>

            <span>
                <?= htmlspecialchars($error) ?>
            </span>

        </div>

    <?php endif; ?>

    <form action="<?= htmlspecialchars(url('/login')) ?>"
        method="POST"
        class="flex flex-col mt-2 gap-5">

        <!-- Campo oculto para la generacion de un token de seguridad -->
        <input type="hidden"
       name="csrf_token"
       value="<?= htmlspecialchars(Csrf::obtenerToken()) ?>">
       
        <div>
            <label for="email" class="block mb-2 font-medium">
                Correo electrónico
            </label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="administrador@gmail.com"
                autocomplete="username"
                required
                value="<?= htmlspecialchars($emailAnterior ?? 'administrador@gmail.com') ?>"
                class="w-full rounded-md border border-borde bg-fondo-primario/50 px-4 py-3 focus:outline-none focus:ring">
        </div>

        <div>
            <label for="password" class="block mb-2 font-medium">
                Contraseña
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Contraseña"
                autocomplete="current-password"
                required
                class="w-full rounded-md border border-borde bg-fondo-primario/50 px-4 py-3 focus:outline-none focus:ring">
        </div>

        <button
            type="submit"
            class="bg-principal font-bold text-texto-invertido px-6 py-3 rounded-lg hover:bg-primary/75 transition cursor-pointer hover:bg-principal-claro">
            Iniciar sesión
        </button>

    </form>

</div>