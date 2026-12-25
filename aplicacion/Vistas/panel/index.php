<h1 class="text-3xl font-bold mb-6">
    <?= htmlspecialchars($titulo) ?>
</h1>

<div class="bg-fondo-secundario p-6 rounded-xl border border-borde">
    <?php if (isset($_SESSION['usuario'])): ?>

        <?php $datosUsuario = $_SESSION['usuario']; ?>
        <h2 class="text-2xl font-semibold text-principal mb-3">
            Bienvenido <?= htmlspecialchars($datosUsuario['nombre']) ?>
        </h2>
    <?php endif; ?>
    <p class="text-texto-principal">
        Desde este panel podrás acceder a las diferentes
        funcionalidades de la aplicación de gestión nutricional.
    </p>

</div>