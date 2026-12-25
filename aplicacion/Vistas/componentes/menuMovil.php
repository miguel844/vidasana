<nav class="fixed bottom-4 inset-x-2 z-50 grid grid-cols-7 md:hidden gap-1 p-2 h-16
            bg-fondo-secundario border border-borde rounded-2xl shadow-lg">

    <a href="<?= htmlspecialchars(url('/panel')) ?>"
        class="flex justify-center items-center rounded-md 
                <?= rutaActiva('/panel') ? 'bg-principal text-texto-invertido' : 'text-principal' ?>">
        <i data-lucide="monitor-activity" class="w-5 h-5"></i>
    </a>

    <a href="<?= htmlspecialchars(url('/usuarios')) ?>"
        class="flex justify-center items-center rounded-md 
                <?= rutaActiva('/usuarios') ? 'bg-principal text-texto-invertido' : 'text-principal' ?>">
        <i data-lucide="users" class="w-5 h-5"></i>
    </a>

    <a href="<?= htmlspecialchars(url('/pacientes')) ?>"
        class="flex justify-center items-center rounded-md 
                <?= rutaActiva('/pacientes') ? 'bg-principal text-texto-invertido' : 'text-principal' ?>">
        <i data-lucide="users" class="w-5 h-5"></i>
    </a>

    <a href="<?= htmlspecialchars(url('/nutricionistas')) ?>"
        class="flex justify-center items-center rounded-md 
                <?= rutaActiva('/nutricionistas') ? 'bg-principal text-texto-invertido' : 'text-principal' ?>">
        <i data-lucide="stethoscope" class="w-5 h-5"></i>
    </a>

    <a href="<?= htmlspecialchars(url('/citas')) ?>"
        class="flex justify-center items-center rounded-md 
                <?= rutaActiva('/citas') ? 'bg-principal text-texto-invertido' : 'text-principal' ?>">
        <i data-lucide="calendar-days" class="w-5 h-5"></i>
    </a>

    <a href="<?= htmlspecialchars(url('/planes')) ?>"
        class="flex justify-center items-center rounded-md 
                <?= rutaActiva('/planes') ? 'bg-principal text-texto-invertido' : 'text-principal' ?>">
        <i data-lucide="book-open-text" class="w-5 h-5"></i>
    </a>

    <a href="<?= htmlspecialchars(url('/alimentos')) ?>"
        class="flex justify-center items-center rounded-md 
            <?= rutaActiva('/alimentos') ? 'bg-principal text-texto-invertido' : 'text-principal' ?>">
        <i data-lucide="apple" class="w-5 h-5"></i>
    </a>



</nav>