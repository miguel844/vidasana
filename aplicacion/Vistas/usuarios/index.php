<h1 class="text-3xl font-bold mb-6">
    <?= htmlspecialchars($titulo) ?>
</h1>
<div class="w-full max-w-full overflow-x-auto">

    <table class="w-full">

        <thead>
            <tr class="bg-principal text-texto-invertido">
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Nombre</th>
                <th class="px-4 py-2">Apellidos</th>
                <th class="px-4 py-2">Estado</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($usuarios as $usuario): ?>

                <tr>
                    <td><?= $usuario['id_usuario'] ?></td>

                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>

                    <td><?= htmlspecialchars($usuario['apellidos']) ?></td>

                    <td><?= $usuario['activo'] ? 'Activo' : 'Inactivo' ?></td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>