<?php
/**
 * Encabezado común.
 * Variables esperadas: $titulo (string), $seccion (string)
 */
$titulo  = $titulo ?? 'Inicio';
$seccion = $seccion ?? '';
$menu = [
    'inicio'    => ['index.php', 'Inicio'],
    'vehiculos' => ['vehiculos.php', 'Vehículos'],
    'personas'  => ['personas.php', 'Conductores y propietarios'],
    'informe'   => ['informe.php', 'Informe'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · <?= e($CONFIG['app']['nombre']) ?></title>
    <link rel="stylesheet" href="assets/css/estilos.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🚚</text></svg>">
</head>
<body>
<header class="barra">
    <div class="contenedor barra__contenido">
        <a class="marca" href="index.php">
            <span class="marca__logo" aria-hidden="true">ACME</span>
            <span class="marca__texto">
                <strong><?= e($CONFIG['app']['nombre']) ?></strong>
                <small><?= e($CONFIG['app']['sistema']) ?></small>
            </span>
        </a>
        <button class="menu-boton" type="button" aria-expanded="false" aria-controls="menu-principal">Menú</button>
        <nav id="menu-principal" class="menu" aria-label="Menú principal">
            <?php foreach ($menu as $clave => [$url, $texto]): ?>
                <a href="<?= e($url) ?>" class="<?= $clave === $seccion ? 'activo' : '' ?>"
                   <?= $clave === $seccion ? 'aria-current="page"' : '' ?>><?= e($texto) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>

<main class="contenedor contenido">
    <?php foreach (obtener_flash() as $aviso): ?>
        <div class="aviso aviso--<?= e($aviso['tipo']) ?>" role="status"><?= e($aviso['mensaje']) ?></div>
    <?php endforeach; ?>
