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

    <!-- App.js -->
    <script src="<?= htmlspecialchars(recurso('js/app.js')) ?>" defer></script>
</head>

<body class="min-h-dvh bg-fondo-primario text-texto-principal">

    <div class="w-full min-h-dvh container mx-auto flex flex-col
                px-2 bg-fondo-secundario border border-borde
                pb-20 md:pb-0">

        <!-- Cargar componente cabecera -->
        <?php require __DIR__ . '/../componentes/cabecera.php'; ?>

        <div class="flex flex-1 w-full min-w-0">

            <!-- Cargar componente menú -->
            <?php require __DIR__ . '/../componentes/menu.php'; ?>

            <main class="flex-1 w-0 min-w-0 p-4 md:p-8 bg-fondo-primario rounded-xl border border-borde">
                
                <?= $contenido ?>

            </main>

        </div>

        <!-- Cargar componente pie -->
        <?php require __DIR__ . '/../componentes/pie.php'; ?>

        <!-- Cargar componente menú móvil -->
        <?php require __DIR__ . '/../componentes/menuMovil.php'; ?>

    </div>

</body>

</html>