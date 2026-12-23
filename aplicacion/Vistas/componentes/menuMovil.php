    <nav class="flex md:hidden gap-1 p-4 justify-between">

        <a href="<?= htmlspecialchars(url('/panel')) ?>" class="text-principal p-3">
            <i data-lucide="monitor-activity" class="w-5 h-5"></i>
        </a>
        
        <a href="<?= htmlspecialchars(url('/usuarios')) ?>" class="p-3 rounded-md text-white bg-primary">
            <i data-lucide="users" class="w-5 h-5"></i>
        </a>


        <!-- Modificar estilo de aqui hacia abajo -->
        <a href="<?= htmlspecialchars(url('/pacientes')) ?>" class="text-principal p-3">
            <i data-lucide="users" class="w-5 h-5"></i>
        </a>
        
        <a href="<?= htmlspecialchars(url('/nutricionistas')) ?>" class="text-principal p-3">
            <i data-lucide="stethoscope" class="w-5 h-5"></i>
        </a>

        <a href="<?= htmlspecialchars(url('/citas')) ?>" class="text-principal p-3">
            <i data-lucide="calendar-days" class="w-5 h-5"></i>
        </a>

        <a href="<?= htmlspecialchars(url('/planes')) ?>" class="text-principal p-3">
            <i data-lucide="book-open-text" class="w-5 h-5"></i>
        </a>

        <a href="<?= htmlspecialchars(url('/alimentos')) ?>" class="text-principal p-3">
            <i data-lucide="apple" class="w-5 h-5"></i>
        </a>


    </nav>