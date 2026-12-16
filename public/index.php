<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$totales = VehiculoModelo::totales();

$titulo = 'Inicio';
$seccion = 'inicio';
require __DIR__ . '/../src/vistas/encabezado.php';
?>
<section class="encabezado-pagina">
    <div>
        <h1>Bienvenido</h1>
        <p class="subtitulo">Registra y consulta los vehículos de la operación diaria, sus conductores y propietarios.</p>
    </div>
</section>

<section class="indicadores" aria-label="Resumen">
    <a class="indicador" href="vehiculos.php">
        <span class="indicador__numero"><?= (int) $totales['vehiculos'] ?></span>
        <span class="indicador__texto">Vehículos registrados</span>
    </a>
    <div class="indicador">
        <span class="indicador__numero"><?= (int) $totales['publicos'] ?></span>
        <span class="indicador__texto">De servicio público</span>
    </div>
    <div class="indicador">
        <span class="indicador__numero"><?= (int) $totales['particulares'] ?></span>
        <span class="indicador__texto">Particulares</span>
    </div>
    <a class="indicador" href="personas.php">
        <span class="indicador__numero"><?= (int) $totales['personas'] ?></span>
        <span class="indicador__texto">Conductores y propietarios</span>
    </a>
</section>

<section class="acciones-rapidas">
    <a class="accion" href="persona_form.php">
        <span class="accion__paso">Paso 1</span>
        <strong>Registrar conductor o propietario</strong>
        <span>Guarda primero los datos de las personas.</span>
    </a>
    <a class="accion" href="vehiculo_form.php">
        <span class="accion__paso">Paso 2</span>
        <strong>Registrar vehículo</strong>
        <span>Asígnale su conductor y su propietario.</span>
    </a>
    <a class="accion" href="informe.php">
        <span class="accion__paso">Consulta</span>
        <strong>Ver informe</strong>
        <span>Placa, marca, conductor y propietario de cada vehículo.</span>
    </a>
</section>

<?php require __DIR__ . '/../src/vistas/pie.php'; ?>
