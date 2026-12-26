<div class="w-full max-w-md mx-auto p-6 md:p-8
            bg-fondo-secundario border border-borde
            rounded-xl text-center flex flex-col
            items-center gap-4">

    <div class="text-texto-invertido bg-principal rounded-full p-5">

        <i data-lucide="<?= htmlspecialchars($icono) ?>"
           class="w-12 h-12"></i>

    </div>

    <span class="text-6xl font-bold text-principal">
        <?= htmlspecialchars((string) $codigo) ?>
    </span>

    <h1 class="text-2xl font-bold text-texto-principal">
        <?= htmlspecialchars($titulo) ?>
    </h1>

    <p class="text-texto-muted">
        <?= htmlspecialchars($mensaje) ?>
    </p>

    <a href="<?= htmlspecialchars(url($rutaInicio)) ?>"
       class="flex items-center justify-center gap-2
              px-6 py-3 bg-principal text-texto-invertido
              rounded-lg hover:bg-principal-oscuro transition-colors">

        <i data-lucide="house" class="w-5 h-5"></i>

        Volver al inicio

    </a>

</div>