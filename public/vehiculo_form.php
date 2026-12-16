<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$id = entero_param($_GET, 'id');
$esEdicion = $id > 0;

$vehiculo = [
    'placa' => '', 'color' => '', 'marca_id' => 0, 'tipo' => '',
    'conductor_id' => 0, 'propietario_id' => 0,
];

if ($esEdicion) {
    $encontrado = VehiculoModelo::buscarPorId($id);
    if (!$encontrado) {
        flash('error', 'El vehículo que buscas no existe.');
        redirigir('vehiculos.php');
    }
    $vehiculo = $encontrado;
}

$errores = [];

if (es_post()) {
    verificar_csrf();
    [$vehiculo, $errores] = Validador::vehiculo($_POST);

    if (!isset($errores['placa']) && VehiculoModelo::existePlaca($vehiculo['placa'], $id)) {
        $errores['placa'] = 'Ya hay un vehículo registrado con esta placa.';
    }
    if (!isset($errores['marca_id']) && !CatalogoModelo::existeMarca($vehiculo['marca_id'])) {
        $errores['marca_id'] = 'La marca seleccionada no es válida.';
    }
    if (!isset($errores['conductor_id']) && !PersonaModelo::existe($vehiculo['conductor_id'])) {
        $errores['conductor_id'] = 'El conductor seleccionado no existe.';
    }
    if (!isset($errores['propietario_id']) && !PersonaModelo::existe($vehiculo['propietario_id'])) {
        $errores['propietario_id'] = 'El propietario seleccionado no existe.';
    }

    if (!$errores) {
        try {
            if ($esEdicion) {
                VehiculoModelo::actualizar($id, $vehiculo);
                flash('exito', 'El vehículo ' . $vehiculo['placa'] . ' se actualizó.');
            } else {
                $id = VehiculoModelo::crear($vehiculo);
                flash('exito', 'El vehículo ' . $vehiculo['placa'] . ' quedó registrado.');
            }
            redirigir('vehiculo_ver.php?id=' . $id);
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') {
                throw $ex;
            }
            $errores['placa'] = 'Ya hay un vehículo registrado con esta placa.';
        }
    }
}

$marcas = CatalogoModelo::marcas();
$personas = PersonaModelo::opciones();

$titulo = $esEdicion ? 'Editar vehículo' : 'Registrar vehículo';
$seccion = 'vehiculos';
require __DIR__ . '/../src/vistas/encabezado.php';

/** Imprime las opciones de personas para un <select>. */
$opcionesPersonas = function (int $seleccionado) use ($personas): void {
    foreach ($personas as $p) {
        printf(
            '<option value="%d"%s>%s — CC %s</option>',
            (int) $p['id'],
            (int) $p['id'] === $seleccionado ? ' selected' : '',
            e($p['apellidos'] . ', ' . trim($p['primer_nombre'] . ' ' . ($p['segundo_nombre'] ?? ''))),
            e(formato_cedula($p['cedula']))
        );
    }
};
?>
<section class="encabezado-pagina">
    <div>
        <h1><?= e($titulo) ?></h1>
        <p class="subtitulo">Los campos con <span class="obligatorio">*</span> son obligatorios.</p>
    </div>
</section>

<?php if (!$personas): ?>
    <div class="vacio">
        <p>Para registrar un vehículo primero necesitas al menos una persona (conductor y propietario).</p>
        <a class="boton" href="persona_form.php?volver=vehiculo">Registrar conductor o propietario</a>
    </div>
<?php else: ?>

<?php if ($errores): ?>
    <div class="aviso aviso--error" role="alert">Revisa los campos marcados en rojo.</div>
<?php endif; ?>

<form class="tarjeta formulario" method="post" novalidate data-validar>
    <?= csrf_campo() ?>

    <fieldset>
        <legend>Datos del vehículo</legend>
        <div class="rejilla">
            <div class="campo<?= campo_error($errores, 'placa') ?>">
                <label for="placa">Placa <span class="obligatorio">*</span></label>
                <input id="placa" name="placa" type="text" maxlength="7" required autocomplete="off"
                       class="entrada-placa" data-mayusculas placeholder="ABC123"
                       pattern="[A-Za-z]{3}[\s\-]?([0-9]{3}|[0-9]{2}[A-Za-z])"
                       value="<?= e($vehiculo['placa']) ?>" aria-describedby="ayuda-placa error-placa">
                <p class="ayuda" id="ayuda-placa">Carro: ABC123 · Moto: ABC12D</p>
                <?= mensaje_error($errores, 'placa') ?>
            </div>

            <div class="campo<?= campo_error($errores, 'marca_id') ?>">
                <label for="marca_id">Marca <span class="obligatorio">*</span></label>
                <select id="marca_id" name="marca_id" required aria-describedby="error-marca_id">
                    <option value="">Selecciona…</option>
                    <?php foreach ($marcas as $m): ?>
                        <option value="<?= (int) $m['id'] ?>" <?= (int) $vehiculo['marca_id'] === (int) $m['id'] ? 'selected' : '' ?>>
                            <?= e($m['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= mensaje_error($errores, 'marca_id') ?>
            </div>

            <div class="campo<?= campo_error($errores, 'color') ?>">
                <label for="color">Color <span class="obligatorio">*</span></label>
                <input id="color" name="color" type="text" maxlength="30" required placeholder="Ej. Blanco"
                       value="<?= e($vehiculo['color']) ?>" aria-describedby="error-color">
                <?= mensaje_error($errores, 'color') ?>
            </div>

            <div class="campo<?= campo_error($errores, 'tipo') ?>">
                <span class="etiqueta-campo" id="tipo-label">Tipo de vehículo <span class="obligatorio">*</span></span>
                <div class="opciones" role="radiogroup" aria-labelledby="tipo-label">
                    <label class="opcion">
                        <input type="radio" name="tipo" value="PARTICULAR" required <?= $vehiculo['tipo'] === 'PARTICULAR' ? 'checked' : '' ?>>
                        Particular
                    </label>
                    <label class="opcion">
                        <input type="radio" name="tipo" value="PUBLICO" <?= $vehiculo['tipo'] === 'PUBLICO' ? 'checked' : '' ?>>
                        Público
                    </label>
                </div>
                <?= mensaje_error($errores, 'tipo') ?>
            </div>
        </div>
    </fieldset>

    <fieldset>
        <legend>Conductor y propietario</legend>
        <div class="rejilla">
            <div class="campo<?= campo_error($errores, 'conductor_id') ?>">
                <label for="conductor_id">Conductor asignado <span class="obligatorio">*</span></label>
                <select id="conductor_id" name="conductor_id" required aria-describedby="error-conductor_id">
                    <option value="">Selecciona…</option>
                    <?php $opcionesPersonas((int) $vehiculo['conductor_id']); ?>
                </select>
                <?= mensaje_error($errores, 'conductor_id') ?>
            </div>

            <div class="campo<?= campo_error($errores, 'propietario_id') ?>">
                <label for="propietario_id">Propietario <span class="obligatorio">*</span></label>
                <select id="propietario_id" name="propietario_id" required aria-describedby="error-propietario_id">
                    <option value="">Selecciona…</option>
                    <?php $opcionesPersonas((int) $vehiculo['propietario_id']); ?>
                </select>
                <label class="opcion opcion--suave">
                    <input type="checkbox" id="mismo-propietario"> El propietario es el mismo conductor
                </label>
                <?= mensaje_error($errores, 'propietario_id') ?>
            </div>
        </div>
        <p class="ayuda">¿No aparece la persona? <a class="enlace" href="persona_form.php?volver=vehiculo">Regístrala aquí</a>.</p>
    </fieldset>

    <div class="formulario__acciones">
        <a class="boton boton--secundario" href="<?= $esEdicion ? 'vehiculo_ver.php?id=' . $id : 'vehiculos.php' ?>">Cancelar</a>
        <button class="boton" type="submit"><?= $esEdicion ? 'Guardar cambios' : 'Registrar vehículo' ?></button>
    </div>
</form>
<?php endif; ?>

<?php require __DIR__ . '/../src/vistas/pie.php'; ?>
