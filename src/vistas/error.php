<?php
/** Página de error. Variables: $titulo, $detalle (HTML ya escapado) */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?></title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
<main class="contenedor contenido">
    <div class="tarjeta tarjeta--error">
        <h1><?= e($titulo) ?></h1>
        <p><?= $detalle ?></p>
        <p><a class="boton boton--secundario" href="index.php">Volver al inicio</a></p>
    </div>
</main>
</body>
</html>
