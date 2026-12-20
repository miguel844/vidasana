<aside class="hidden md:flex w-64 bg-white p-4">

    <nav class="flex flex-col gap-1">

        <a href="<?= htmlspecialchars(url('/panel')) ?>" class="flex items-center gap-3 px-4 py-3 text-primary
        rounded-md ring-2 ring-transparent
        hover:text-white hover:bg-primary transition">
            <i data-lucide="monitor-activity" class="w-5 h-5"></i>
            <span class="font-bold">Panel principal</span>
        </a>
        
        <a href="<?= htmlspecialchars(url('/usuarios')) ?>" class="flex items-center gap-3 px-4 py-3
        rounded-md ring-2 ring-black
        text-black bg-primary">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span class="font-bold">Usuarios</span>
        </a>


        <!-- Modificar estilo de aqui hacia abajo -->
        <a href="<?= htmlspecialchars(url('/pacientes')) ?>" class="flex items-center gap-3 px-4 py-3 text-primary rounded-md
        hover:text-white hover:bg-primary transition">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span class="font-bold">Pacientes</span>
        </a>
        
        <a href="<?= htmlspecialchars(url('/nutricionistas')) ?>" class="flex items-center gap-3 px-4 py-3 text-primary rounded-md
        hover:text-white hover:bg-primary transition">
            <i data-lucide="stethoscope" class="w-5 h-5"></i>
            <span class="font-bold">Nutricionistas</span>
        </a>

        <a href="<?= htmlspecialchars(url('/citas')) ?>" class="flex items-center gap-3 px-4 py-3 text-primary rounded-md
        hover:text-white hover:bg-primary transition">
            <i data-lucide="calendar-days" class="w-5 h-5"></i>
            <span class="font-bold">Citas</span>
        </a>

        <a href="<?= htmlspecialchars(url('/planes')) ?>" class="flex items-center gap-3 px-4 py-3 text-primary rounded-md
        hover:text-white hover:bg-primary transition">
            <i data-lucide="book-open-text" class="w-5 h-5"></i>
            <span class="font-bold">Planes nutricionales</span>
        </a>

        <a href="<?= htmlspecialchars(url('/alimentos')) ?>" class="flex items-center gap-3 px-4 py-3 text-primary rounded-md
        hover:text-white hover:bg-primary transition">
            <i data-lucide="apple" class="w-5 h-5"></i>
            <span class="font-bold">Alimentos</span>
        </a>


    </nav>

</aside>