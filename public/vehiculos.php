<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$buscar = texto_busqueda();
$vehiculos = VehiculoModelo::listar($buscar);

$titulo = 'Vehículos';
$seccion = 'vehiculos';
require __DIR__ . '/../src/vistas/encabezado.php';
?>
<section class="encabezado-pagina">
    <div>
        <h1>Vehículos</h1>
        <p class="subtitulo">Consulta cada vehículo con su conductor asignado y su propietario.</p>
    </div>
    <a class="boton" href="vehiculo_form.php">+ Registrar vehículo</a>
</section>

<form class="buscador" method="get" role="search">
    <label class="sr-only" for="q">Buscar vehículo</label>
    <input type="search" id="q" name="q" value="<?= e($buscar) ?>"
           placeholder="Buscar por placa, marca, color, cédula o nombre…">
    <button class="boton boton--secundario" type="submit">Buscar</button>
    <?php if ($buscar !== ''): ?><a class="enlace" href="vehiculos.php">Limpiar</a><?php endif; ?>
</form>

<?php if (!$vehiculos): ?>
    <div class="vacio">
        <?php if ($buscar !== ''): ?>
            <p>No hay vehículos que coincidan con “<?= e($buscar) ?>”.</p>
        <?php else: ?>
            <p>Todavía no hay vehículos registrados.</p>
            <a class="boton" href="vehiculo_form.php">Registrar el primer vehículo</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
            <tr>
                <th scope="col">Placa</th>
                <th scope="col">Marca</th>
                <th scope="col">Color</th>
                <th scope="col">Tipo</th>
                <th scope="col">Conductor</th>
                <th scope="col">Propietario</th>
                <th scope="col"><span class="sr-only">Acciones</span></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($vehiculos as $v): ?>
                <tr>
                    <td data-titulo="Placa"><a class="placa" href="vehiculo_ver.php?id=<?= (int) $v['id'] ?>"><?= e($v['placa']) ?></a></td>
                    <td data-titulo="Marca"><?= e($v['marca']) ?></td>
                    <td data-titulo="Color"><?= e($v['color']) ?></td>
                    <td data-titulo="Tipo">
                        <span class="etiqueta <?= $v['tipo'] === 'PUBLICO' ? 'etiqueta--publico' : '' ?>"><?= e(tipo_vehiculo($v['tipo'])) ?></span>
                    </td>
                    <td data-titulo="Conductor">
                        <div><?= e(nombre_completo($v, 'c_')) ?>
                            <small class="texto-suave">CC <?= e(formato_cedula($v['c_cedula'])) ?></small></div>
                    </td>
                    <td data-titulo="Propietario">
                        <div><?= e(nombre_completo($v, 'p_')) ?>
                            <small class="texto-suave">CC <?= e(formato_cedula($v['p_cedula'])) ?></small></div>
                    </td>
                    <td class="celda-acciones"><div class="acciones">
                        <a class="boton boton--pequeno" href="vehiculo_ver.php?id=<?= (int) $v['id'] ?>">Ver</a>
                        <a class="boton boton--pequeno boton--secundario" href="vehiculo_form.php?id=<?= (int) $v['id'] ?>">Editar</a>
                        <form method="post" action="vehiculo_eliminar.php"
                              data-confirmar="¿Eliminar el vehículo <?= e($v['placa']) ?>? Esta acción no se puede deshacer.">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
                            <button class="boton boton--pequeno boton--peligro" type="submit">Eliminar</button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="texto-suave"><?= count($vehiculos) ?> vehículo(s)</p>
<?php endif; ?>

<?php require __DIR__ . '/../src/vistas/pie.php'; ?>
