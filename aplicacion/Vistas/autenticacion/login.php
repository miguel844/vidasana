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

    <form action="<?= htmlspecialchars(url('/login')) ?>"
        method="POST"
        class="flex flex-col gap-5 mt-6">

        <div>
            <label for="email" class="block mb-2 font-medium">
                Correo electrónico
            </label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="ejemplo@ejemplo.com"
                autocomplete="username"
                required

                value="administrador@gmail.com"
                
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

                value="VidaSana123!"

                class="w-full rounded-md border border-borde bg-fondo-primario/50 px-4 py-3 focus:outline-none focus:ring">
        </div>

        <button
            type="submit"
            class="bg-principal font-bold text-texto-invertido px-6 py-3 rounded-lg hover:bg-primary/75 transition cursor-pointer hover:bg-principal-claro">
            Iniciar sesión
        </button>

    </form>

</div>