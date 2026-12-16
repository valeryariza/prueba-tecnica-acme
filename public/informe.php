<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$buscar = texto_busqueda();
$filas = VehiculoModelo::informe($buscar);

// Descarga en CSV (se abre directo en Excel)
if (($_GET['formato'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="informe_vehiculos_' . date('Y-m-d') . '.csv"');
    $salida = fopen('php://output', 'w');
    fwrite($salida, "\xEF\xBB\xBF"); // BOM para que Excel reconozca las tildes
    fputcsv($salida, ['Placa', 'Marca', 'Nombre completo del conductor', 'Nombre completo del propietario'], ';');
    foreach ($filas as $f) {
        fputcsv($salida, [$f['placa'], $f['marca'], $f['conductor'], $f['propietario']], ';');
    }
    fclose($salida);
    exit;
}

$titulo = 'Informe de vehículos';
$seccion = 'informe';
require __DIR__ . '/../src/vistas/encabezado.php';
$consulta = $buscar !== '' ? '&q=' . urlencode($buscar) : '';
?>
<section class="encabezado-pagina">
    <div>
        <h1>Informe de vehículos</h1>
        <p class="subtitulo">Placa, marca, conductor y propietario de cada vehículo · Generado el <?= e(date('d/m/Y h:i a')) ?></p>
    </div>
    <div class="grupo-botones no-imprimir">
        <button class="boton boton--secundario" type="button" data-imprimir>Imprimir</button>
        <a class="boton" href="informe.php?formato=csv<?= e($consulta) ?>">Descargar Excel (CSV)</a>
    </div>
</section>

<form class="buscador no-imprimir" method="get" role="search">
    <label class="sr-only" for="q">Filtrar informe</label>
    <input type="search" id="q" name="q" value="<?= e($buscar) ?>" placeholder="Filtrar por placa, marca o nombre…">
    <button class="boton boton--secundario" type="submit">Filtrar</button>
    <?php if ($buscar !== ''): ?><a class="enlace" href="informe.php">Limpiar</a><?php endif; ?>
</form>

<?php if (!$filas): ?>
    <div class="vacio">
        <p><?= $buscar !== '' ? 'No hay resultados para “' . e($buscar) . '”.' : 'Aún no hay vehículos para mostrar en el informe.' ?></p>
    </div>
<?php else: ?>
    <div class="tabla-contenedor">
        <table class="tabla tabla--informe">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Placa</th>
                <th scope="col">Marca</th>
                <th scope="col">Nombre completo del conductor</th>
                <th scope="col">Nombre completo del propietario</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($filas as $i => $f): ?>
                <tr>
                    <td data-titulo="#"><?= $i + 1 ?></td>
                    <td data-titulo="Placa"><span class="placa"><?= e($f['placa']) ?></span></td>
                    <td data-titulo="Marca"><?= e($f['marca']) ?></td>
                    <td data-titulo="Conductor"><?= e($f['conductor']) ?></td>
                    <td data-titulo="Propietario"><?= e($f['propietario']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
            <tr><td colspan="5">Total: <?= count($filas) ?> vehículo(s)</td></tr>
            </tfoot>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../src/vistas/pie.php'; ?>
