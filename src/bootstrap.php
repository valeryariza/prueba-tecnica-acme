<?php
declare(strict_types=1);

/**
 * Punto de arranque: se incluye al inicio de cada página pública.
 */

mb_internal_encoding('UTF-8');
date_default_timezone_set('America/Bogota');

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Validador.php';
require_once __DIR__ . '/modelos/CatalogoModelo.php';
require_once __DIR__ . '/modelos/PersonaModelo.php';
require_once __DIR__ . '/modelos/VehiculoModelo.php';

$CONFIG = require __DIR__ . '/config.php';
Database::configurar($CONFIG['db']);

// Sesión con cookie protegida
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (($_SERVER['HTTPS'] ?? '') === 'on') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
]);
session_start();

// Cabeceras básicas de seguridad
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

/**
 * Si algo falla (por ejemplo, la base de datos no está creada),
 * se muestra una página clara en lugar de un error técnico.
 */
set_exception_handler(function (Throwable $error) use ($CONFIG): void {
    error_log('[ACME] ' . $error);
    http_response_code(500);

    $esConexion = $error instanceof PDOException
        && in_array((int) ($error->errorInfo[1] ?? 0), [1044, 1045, 1049, 2002, 2005, 2006], true);

    $titulo = 'Ocurrió un error';
    $detalle = $esConexion
        ? 'No fue posible conectarse a la base de datos <strong>' . e($CONFIG['db']['nombre']) . '</strong>. '
          . 'Verifica que MySQL esté encendido y que hayas ejecutado el script <code>database/acme.sql</code>. '
          . 'Los datos de conexión se configuran en <code>src/config.php</code>.'
        : 'No se pudo completar la operación. Intenta de nuevo y, si el problema continúa, revisa el registro de errores del servidor.';

    if (!headers_sent()) {
        header('Content-Type: text/html; charset=UTF-8');
    }
    require __DIR__ . '/vistas/error.php';
    exit;
});
