<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

if (!es_post()) {
    redirigir('vehiculos.php');
}
verificar_csrf();

$id = entero_param($_POST, 'id');
$vehiculo = $id > 0 ? VehiculoModelo::buscarPorId($id) : null;

if (!$vehiculo) {
    flash('error', 'El vehículo que intentas eliminar no existe.');
    redirigir('vehiculos.php');
}

VehiculoModelo::eliminar($id);
flash('exito', 'El vehículo ' . $vehiculo['placa'] . ' fue eliminado.');
redirigir('vehiculos.php');
