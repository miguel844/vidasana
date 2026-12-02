<!DOCTYPE html>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($titulo) ?> | VidaSana</title>

    <link rel="stylesheet" href="<?= htmlspecialchars(recurso('css/app.css')) ?>">
</head>

<body class="min-h-screen flex flex-col bg-gray-100">

    <!-- 1. Cargar componente cabecera -->
    <?php require __DIR__ . '/../componentes/cabecera.php'; ?>

    <div class="flex flex-1">

        <!-- 2. Cargar componente menú -->
        <?php require __DIR__ . '/../componentes/menu.php'; ?>

        <main class="flex-1 p-8">

            <?= $contenido ?>

        </main>

    </div>

    <!-- 3. Cargar componente pie -->
    <?php require __DIR__ . '/../componentes/pie.php'; ?>

</body>

</html>