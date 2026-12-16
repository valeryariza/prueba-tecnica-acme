<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$id = entero_param($_GET, 'id');
$v = $id > 0 ? VehiculoModelo::buscarPorId($id) : null;

if (!$v) {
    flash('error', 'El vehículo que buscas no existe.');
    redirigir('vehiculos.php');
}

$mismaPersona = (int) $v['conductor_id'] === (int) $v['propietario_id'];

/** Ficha de una persona (prefijo c_ = conductor, p_ = propietario). */
$fichaPersona = function (string $rol, string $prefijo) use ($v): void { ?>
    <article class="tarjeta ficha">
        <h2><?= e($rol) ?></h2>
        <dl class="datos">
            <div><dt>Nombre completo</dt><dd><strong><?= e(nombre_completo($v, $prefijo)) ?></strong></dd></div>
            <div><dt>Cédula</dt><dd><?= e(formato_cedula($v[$prefijo . 'cedula'])) ?></dd></div>
            <div><dt>Primer nombre</dt><dd><?= e($v[$prefijo . 'primer_nombre']) ?></dd></div>
            <div><dt>Segundo nombre</dt><dd><?= e($v[$prefijo . 'segundo_nombre'] ?: '—') ?></dd></div>
            <div><dt>Apellidos</dt><dd><?= e($v[$prefijo . 'apellidos']) ?></dd></div>
            <div><dt>Dirección</dt><dd><?= e($v[$prefijo . 'direccion']) ?></dd></div>
            <div><dt>Teléfono</dt><dd><a class="enlace" href="tel:<?= e($v[$prefijo . 'telefono']) ?>"><?= e(formato_telefono($v[$prefijo . 'telefono'])) ?></a></dd></div>
            <div><dt>Ciudad</dt><dd><?= e($v[$prefijo . 'ciudad']) ?> (<?= e($v[$prefijo . 'departamento']) ?>)</dd></div>
        </dl>
    </article>
<?php };

$titulo = 'Vehículo ' . $v['placa'];
$seccion = 'vehiculos';
require __DIR__ . '/../src/vistas/encabezado.php';
?>
<section class="encabezado-pagina">
    <div>
        <p class="miga"><a class="enlace" href="vehiculos.php">Vehículos</a> / <?= e($v['placa']) ?></p>
        <h1 class="titulo-placa"><span class="placa placa--grande"><?= e($v['placa']) ?></span></h1>
    </div>
    <div class="grupo-botones">
        <a class="boton boton--secundario" href="vehiculo_form.php?id=<?= (int) $v['id'] ?>">Editar</a>
        <form method="post" action="vehiculo_eliminar.php"
              data-confirmar="¿Eliminar el vehículo <?= e($v['placa']) ?>? Esta acción no se puede deshacer.">
            <?= csrf_campo() ?>
            <input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
            <button class="boton boton--peligro" type="submit">Eliminar</button>
        </form>
    </div>
</section>

<article class="tarjeta">
    <h2>Datos del vehículo</h2>
    <dl class="datos datos--fila">
        <div><dt>Placa</dt><dd><?= e($v['placa']) ?></dd></div>
        <div><dt>Marca</dt><dd><?= e($v['marca']) ?></dd></div>
        <div><dt>Color</dt><dd><?= e($v['color']) ?></dd></div>
        <div><dt>Tipo</dt><dd><span class="etiqueta <?= $v['tipo'] === 'PUBLICO' ? 'etiqueta--publico' : '' ?>"><?= e(tipo_vehiculo($v['tipo'])) ?></span></dd></div>
    </dl>
</article>

<?php if ($mismaPersona): ?>
    <div class="aviso aviso--info">El propietario de este vehículo también es su conductor.</div>
<?php endif; ?>

<div class="dos-columnas">
    <?php $fichaPersona('Conductor', 'c_'); ?>
    <?php $fichaPersona('Propietario', 'p_'); ?>
</div>

<?php require __DIR__ . '/../src/vistas/pie.php'; ?>
