<h1 class="text-3xl font-bold mb-6">
    <?= htmlspecialchars($titulo) ?>
</h1>

<table>
    <thead>
        <tr>
            <th class="px-8 py-2 bg-principal text-texto-invertido">ID</th>
            <th class="px-8 py-2 bg-principal text-texto-invertido">Nombre</th>
            <th class="px-8 py-2 bg-principal text-texto-invertido">Apellidos</th>
            <th class="px-8 py-2 bg-principal text-texto-invertido">Estado</th>
        </tr>
    </thead>

    <tbody>

        <?php foreach ($usuarios as $usuario): ?>

            <tr>
                <td><?= $usuario['id_usuario'] ?></td>

                <td><?= htmlspecialchars($usuario['nombre']) ?></td>

                <td><?= htmlspecialchars($usuario['apellidos']) ?></td>

                <td>
                    <?= $usuario['activo'] ? 'Activo' : 'Inactivo' ?>
                </td>
            </tr>

        <?php endforeach; ?>

    </tbody>
</table>