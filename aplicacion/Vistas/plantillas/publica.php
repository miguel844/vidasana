<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($titulo) ?> | VidaSana</title>

    <link rel="stylesheet" href="<?= htmlspecialchars(recurso('css/app.css')) ?>">
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100">
    <?= $contenido ?>
</body>

</html>