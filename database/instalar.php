<?php
/**
 * Instalador por consola: crea la base de datos, las tablas y los catálogos.
 *
 *   php database/instalar.php                     -> estructura + catálogos
 *   php database/instalar.php --con-datos-prueba  -> además carga datos de ejemplo
 *
 * Usa la misma configuración que la aplicación (src/config.php o variables
 * de entorno). Es seguro ejecutarlo varias veces: no borra información.
 * En Docker/Railway se ejecuta solo al arrancar el contenedor.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../src/helpers.php';
$config = (require __DIR__ . '/../src/config.php')['db'];

$nombreBd = $config['nombre'];
if (!preg_match('/^[A-Za-z0-9_]+$/', $nombreBd)) {
    fwrite(STDERR, "Nombre de base de datos no válido: {$nombreBd}\n");
    exit(1);
}

$conDatos = in_array('--con-datos-prueba', $argv, true) || env('CARGAR_DATOS_PRUEBA') === '1';

// Conexión (con reintentos, por si MySQL todavía está arrancando)
$dsn = sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $config['host'], $config['puerto']);
$pdo = null;
for ($intento = 1; $intento <= 10; $intento++) {
    try {
        $pdo = new PDO($dsn, $config['usuario'], $config['clave'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        break;
    } catch (PDOException $ex) {
        fwrite(STDERR, "Intento {$intento}: no se pudo conectar a MySQL ({$ex->getMessage()})\n");
        sleep(3);
    }
}
if (!$pdo) {
    fwrite(STDERR, "No fue posible conectarse a MySQL.\n");
    exit(1);
}

$pdo->exec("CREATE DATABASE IF NOT EXISTS `{$nombreBd}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `{$nombreBd}`");

/** Ejecuta un archivo .sql sentencia por sentencia (omite CREATE DATABASE y USE). */
$ejecutar = function (string $archivo) use ($pdo): int {
    $sql = (string) file_get_contents($archivo);
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    $sentencias = preg_split('/;\s*(?:\r?\n|$)/', $sql);
    $total = 0;
    foreach ($sentencias as $sentencia) {
        $sentencia = trim($sentencia);
        if ($sentencia === '' || preg_match('/^(CREATE\s+DATABASE|USE)\b/i', $sentencia)) {
            continue;
        }
        $pdo->exec($sentencia);
        $total++;
    }
    return $total;
};

$n = $ejecutar(__DIR__ . '/acme.sql');
echo "Base de datos '{$nombreBd}' lista ({$n} sentencias ejecutadas).\n";

if ($conDatos) {
    $n = $ejecutar(__DIR__ . '/datos_prueba.sql');
    echo "Datos de prueba cargados ({$n} sentencias).\n";
}
