<h1 class="text-3xl font-bold text-primary mb-6">
    <?= htmlspecialchars($titulo) ?>
</h1>

<table>
    <thead>
        <tr>
            <th class="px-8 py-2 bg-primary text-white">ID</th>
            <th class="px-8 py-2 bg-primary text-white">Nombre</th>
            <th class="px-8 py-2 bg-primary text-white">Apellidos</th>
            <th class="px-8 py-2 bg-primary text-white">Estado</th>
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