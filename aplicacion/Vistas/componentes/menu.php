<aside class="hidden md:flex">

    <nav class="w-full flex flex-col gap-1 pr-2">

        <a href="<?= htmlspecialchars(url('/panel')) ?>" class="flex items-center gap-3 px-4 py-2 text-principal
        rounded-md border-2 border-transparent hover:border-principal transition">
            <i data-lucide="monitor-activity" class="w-5 h-5"></i>
            <span class="font-bold">Panel principal</span>
        </a>
        
        <a href="<?= htmlspecialchars(url('/usuarios')) ?>" class="flex items-center gap-3 px-4 py-2 text-texto-invertido
        rounded-md border-2 border-principal bg-principal transition">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span class="font-bold">Usuarios</span>
        </a>

        <a href="<?= htmlspecialchars(url('/pacientes')) ?>" class="flex items-center gap-3 px-4 py-2 text-principal
        rounded-md border-2 border-transparent hover:border-principal transition">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span class="font-bold">Pacientes</span>
        </a>
        
        <a href="<?= htmlspecialchars(url('/nutricionistas')) ?>" class="flex items-center gap-3 px-4 py-2 text-principal
        rounded-md border-2 border-transparent hover:border-principal transition">
            <i data-lucide="stethoscope" class="w-5 h-5"></i>
            <span class="font-bold">Nutricionistas</span>
        </a>

        <a href="<?= htmlspecialchars(url('/citas')) ?>" class="flex items-center gap-3 px-4 py-2 text-principal
        rounded-md border-2 border-transparent hover:border-principal transition">
            <i data-lucide="calendar-days" class="w-5 h-5"></i>
            <span class="font-bold">Citas</span>
        </a>

        <a href="<?= htmlspecialchars(url('/planes')) ?>" class="flex items-center gap-3 px-4 py-2 text-principal
        rounded-md border-2 border-transparent hover:border-principal transition">
            <i data-lucide="book-open-text" class="w-5 h-5"></i>
            <span class="font-bold">Planes nutricionales</span>
        </a>

        <a href="<?= htmlspecialchars(url('/alimentos')) ?>" class="flex items-center gap-3 px-4 py-2 text-principal
        rounded-md border-2 border-transparent hover:border-principal transition">
            <i data-lucide="apple" class="w-5 h-5"></i>
            <span class="font-bold">Alimentos</span>
        </a>


    </nav>

</aside>