<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

if (!es_post()) {
    redirigir('personas.php');
}
verificar_csrf();

$id = entero_param($_POST, 'id');
$persona = $id > 0 ? PersonaModelo::buscarPorId($id) : null;

if (!$persona) {
    flash('error', 'La persona que intentas eliminar no existe.');
    redirigir('personas.php');
}

$asociados = PersonaModelo::vehiculosAsociados($id);
if ($asociados > 0) {
    flash('error', 'No se puede eliminar a ' . nombre_completo($persona) . ': está asignada a '
        . $asociados . ' vehículo(s) como conductor o propietario. Cambia esa asignación primero.');
    redirigir('personas.php');
}

PersonaModelo::eliminar($id);
flash('exito', nombre_completo($persona) . ' fue eliminada.');
redirigir('personas.php');
