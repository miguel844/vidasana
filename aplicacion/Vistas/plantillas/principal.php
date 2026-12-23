<!DOCTYPE html>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($titulo) ?> | VidaSana</title>

    <link rel="stylesheet" href="<?= htmlspecialchars(recurso('css/app.css')) ?>">

    <link rel="icon" href="<?= htmlspecialchars(recurso('img/favicon/favicon.ico')) ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= htmlspecialchars(recurso('img/favicon/favicon-32x32.png')) ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= htmlspecialchars(recurso('img/favicon/favicon-16x16.png')) ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= htmlspecialchars(recurso('img/favicon/apple-touch-icon.png')) ?>">
    <link rel="manifest" href="/site.webmanifest">

    <!-- Iconos -->
    <script src="<?= htmlspecialchars(recurso('js/iconos.js')) ?>" defer></script>
</head>

<body class="bg-fondo-primario text-texto-principal dark">
    <div class="min-h-screen container mx-auto flex flex-col px-2 bg-fondo-secundario border-x border-borde">

        <!-- 1. Cargar componente cabecera -->
        <?php require __DIR__ . '/../componentes/cabecera.php'; ?>

        <div class="flex flex-1">

            <!-- 2. Cargar componente menú -->
            <?php require __DIR__ . '/../componentes/menu.php'; ?>

            <main class="flex-1 p-8 bg-fondo-primario rounded-xl border border-borde">

                <?= $contenido ?>

            </main>

        </div>

        <!-- 3. Cargar componente pie -->
        <?php require __DIR__ . '/../componentes/pie.php'; ?>
        <?php require __DIR__ . '/../componentes/menuMovil.php'; ?>
    </div>
</body>

</html>