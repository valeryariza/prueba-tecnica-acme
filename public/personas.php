<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$buscar = texto_busqueda();
$personas = PersonaModelo::listar($buscar);

$titulo = 'Conductores y propietarios';
$seccion = 'personas';
require __DIR__ . '/../src/vistas/encabezado.php';
?>
<section class="encabezado-pagina">
    <div>
        <h1>Conductores y propietarios</h1>
        <p class="subtitulo">Una misma persona puede ser conductora de un vehículo y propietaria de otro.</p>
    </div>
    <a class="boton" href="persona_form.php">+ Registrar persona</a>
</section>

<form class="buscador" method="get" role="search">
    <label class="sr-only" for="q">Buscar persona</label>
    <input type="search" id="q" name="q" value="<?= e($buscar) ?>" placeholder="Buscar por cédula o nombre…">
    <button class="boton boton--secundario" type="submit">Buscar</button>
    <?php if ($buscar !== ''): ?><a class="enlace" href="personas.php">Limpiar</a><?php endif; ?>
</form>

<?php if (!$personas): ?>
    <div class="vacio">
        <?php if ($buscar !== ''): ?>
            <p>No hay personas que coincidan con “<?= e($buscar) ?>”.</p>
        <?php else: ?>
            <p>Todavía no hay conductores ni propietarios registrados.</p>
            <a class="boton" href="persona_form.php">Registrar la primera persona</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
            <tr>
                <th scope="col">Cédula</th>
                <th scope="col">Nombre completo</th>
                <th scope="col">Teléfono</th>
                <th scope="col">Dirección</th>
                <th scope="col">Ciudad</th>
                <th scope="col">Vehículos</th>
                <th scope="col"><span class="sr-only">Acciones</span></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($personas as $p):
                $enUso = ((int) $p['total_conduce'] + (int) $p['total_propios']) > 0; ?>
                <tr>
                    <td data-titulo="Cédula" class="sin-corte"><?= e(formato_cedula($p['cedula'])) ?></td>
                    <td data-titulo="Nombre"><strong><?= e(nombre_completo($p)) ?></strong></td>
                    <td data-titulo="Teléfono" class="sin-corte"><?= e(formato_telefono($p['telefono'])) ?></td>
                    <td data-titulo="Dirección"><?= e($p['direccion']) ?></td>
                    <td data-titulo="Ciudad"><?= e($p['ciudad']) ?></td>
                    <td data-titulo="Vehículos">
                        <?php if ($enUso): ?>
                            <a class="enlace" href="vehiculos.php?q=<?= e(urlencode($p['cedula'])) ?>">
                                <?php if ((int) $p['total_conduce'] > 0): ?>
                                    <span class="etiqueta">Conduce <?= (int) $p['total_conduce'] ?></span>
                                <?php endif; ?>
                                <?php if ((int) $p['total_propios'] > 0): ?>
                                    <span class="etiqueta etiqueta--alterna">Dueño de <?= (int) $p['total_propios'] ?></span>
                                <?php endif; ?>
                            </a>
                        <?php else: ?>
                            <span class="texto-suave">Sin asignar</span>
                        <?php endif; ?>
                    </td>
                    <td class="celda-acciones"><div class="acciones">
                        <a class="boton boton--pequeno boton--secundario" href="persona_form.php?id=<?= (int) $p['id'] ?>">Editar</a>
                        <?php if ($enUso): ?>
                            <button class="boton boton--pequeno boton--peligro" type="button" disabled
                                    title="Está asignada a un vehículo. Cambia la asignación antes de eliminarla.">Eliminar</button>
                        <?php else: ?>
                            <form method="post" action="persona_eliminar.php"
                                  data-confirmar="¿Eliminar a <?= e(nombre_completo($p)) ?>? Esta acción no se puede deshacer.">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button class="boton boton--pequeno boton--peligro" type="submit">Eliminar</button>
                            </form>
                        <?php endif; ?>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="texto-suave"><?= count($personas) ?> persona(s)</p>
<?php endif; ?>

<?php require __DIR__ . '/../src/vistas/pie.php'; ?>
