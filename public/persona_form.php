<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$id = entero_param($_GET, 'id');
$volverAVehiculo = ($_GET['volver'] ?? '') === 'vehiculo';
$esEdicion = $id > 0;

$persona = [
    'cedula' => '', 'primer_nombre' => '', 'segundo_nombre' => '', 'apellidos' => '',
    'direccion' => '', 'telefono' => '', 'ciudad_id' => 0,
];

if ($esEdicion) {
    $encontrada = PersonaModelo::buscarPorId($id);
    if (!$encontrada) {
        flash('error', 'La persona que buscas no existe.');
        redirigir('personas.php');
    }
    $persona = $encontrada;
}

$errores = [];

if (es_post()) {
    verificar_csrf();
    [$persona, $errores] = Validador::persona($_POST);

    if (!isset($errores['cedula']) && PersonaModelo::existeCedula($persona['cedula'], $id)) {
        $errores['cedula'] = 'Ya hay una persona registrada con esta cédula.';
    }
    if (!isset($errores['ciudad_id']) && !CatalogoModelo::existeCiudad($persona['ciudad_id'])) {
        $errores['ciudad_id'] = 'La ciudad seleccionada no es válida.';
    }

    if (!$errores) {
        try {
            if ($esEdicion) {
                PersonaModelo::actualizar($id, $persona);
                flash('exito', 'Los datos de ' . nombre_completo($persona) . ' se actualizaron.');
            } else {
                PersonaModelo::crear($persona);
                flash('exito', nombre_completo($persona) . ' quedó registrada.');
            }
            redirigir($volverAVehiculo ? 'vehiculo_form.php' : 'personas.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') {
                throw $ex;
            }
            $errores['cedula'] = 'Ya hay una persona registrada con esta cédula.';
        }
    }
}

$ciudades = CatalogoModelo::ciudades();

$titulo = $esEdicion ? 'Editar persona' : 'Registrar persona';
$seccion = 'personas';
require __DIR__ . '/../src/vistas/encabezado.php';
?>
<section class="encabezado-pagina">
    <div>
        <h1><?= e($titulo) ?></h1>
        <p class="subtitulo">Datos del conductor o propietario. Los campos con <span class="obligatorio">*</span> son obligatorios.</p>
    </div>
</section>

<?php if ($errores): ?>
    <div class="aviso aviso--error" role="alert">Revisa los campos marcados en rojo.</div>
<?php endif; ?>

<form class="tarjeta formulario" method="post" novalidate data-validar>
    <?= csrf_campo() ?>

    <div class="rejilla">
        <div class="campo<?= campo_error($errores, 'cedula') ?>">
            <label for="cedula">Número de cédula <span class="obligatorio">*</span></label>
            <input id="cedula" name="cedula" type="text" inputmode="numeric" autocomplete="off"
                   maxlength="13" pattern="[0-9.\s]{5,13}" required data-solo-numeros
                   value="<?= e($persona['cedula']) ?>" aria-describedby="ayuda-cedula error-cedula">
            <p class="ayuda" id="ayuda-cedula">Solo números, sin puntos.</p>
            <?= mensaje_error($errores, 'cedula') ?>
        </div>

        <div class="campo<?= campo_error($errores, 'ciudad_id') ?>">
            <label for="ciudad_id">Ciudad <span class="obligatorio">*</span></label>
            <select id="ciudad_id" name="ciudad_id" required aria-describedby="error-ciudad_id">
                <option value="">Selecciona…</option>
                <?php foreach ($ciudades as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= (int) $persona['ciudad_id'] === (int) $c['id'] ? 'selected' : '' ?>>
                        <?= e($c['nombre']) ?> (<?= e($c['departamento']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <?= mensaje_error($errores, 'ciudad_id') ?>
        </div>

        <div class="campo<?= campo_error($errores, 'primer_nombre') ?>">
            <label for="primer_nombre">Primer nombre <span class="obligatorio">*</span></label>
            <input id="primer_nombre" name="primer_nombre" type="text" maxlength="30" required
                   autocomplete="given-name" value="<?= e($persona['primer_nombre']) ?>" aria-describedby="error-primer_nombre">
            <?= mensaje_error($errores, 'primer_nombre') ?>
        </div>

        <div class="campo<?= campo_error($errores, 'segundo_nombre') ?>">
            <label for="segundo_nombre">Segundo nombre</label>
            <input id="segundo_nombre" name="segundo_nombre" type="text" maxlength="30"
                   autocomplete="additional-name" value="<?= e($persona['segundo_nombre']) ?>" aria-describedby="error-segundo_nombre">
            <?= mensaje_error($errores, 'segundo_nombre') ?>
        </div>

        <div class="campo campo--ancho<?= campo_error($errores, 'apellidos') ?>">
            <label for="apellidos">Apellidos <span class="obligatorio">*</span></label>
            <input id="apellidos" name="apellidos" type="text" maxlength="60" required
                   autocomplete="family-name" value="<?= e($persona['apellidos']) ?>" aria-describedby="error-apellidos">
            <?= mensaje_error($errores, 'apellidos') ?>
        </div>

        <div class="campo campo--ancho<?= campo_error($errores, 'direccion') ?>">
            <label for="direccion">Dirección <span class="obligatorio">*</span></label>
            <input id="direccion" name="direccion" type="text" maxlength="100" required minlength="5"
                   autocomplete="street-address" placeholder="Ej. Calle 72 # 45-18"
                   value="<?= e($persona['direccion']) ?>" aria-describedby="error-direccion">
            <?= mensaje_error($errores, 'direccion') ?>
        </div>

        <div class="campo<?= campo_error($errores, 'telefono') ?>">
            <label for="telefono">Teléfono <span class="obligatorio">*</span></label>
            <input id="telefono" name="telefono" type="tel" inputmode="numeric" maxlength="14" required
                   data-solo-numeros autocomplete="tel" placeholder="Ej. 3001234567"
                   value="<?= e($persona['telefono']) ?>" aria-describedby="ayuda-telefono error-telefono">
            <p class="ayuda" id="ayuda-telefono">Celular o fijo de 10 dígitos.</p>
            <?= mensaje_error($errores, 'telefono') ?>
        </div>
    </div>

    <div class="formulario__acciones">
        <a class="boton boton--secundario" href="<?= $volverAVehiculo ? 'vehiculo_form.php' : 'personas.php' ?>">Cancelar</a>
        <button class="boton" type="submit"><?= $esEdicion ? 'Guardar cambios' : 'Registrar persona' ?></button>
    </div>
</form>

<?php require __DIR__ . '/../src/vistas/pie.php'; ?>
