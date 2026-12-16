<?php
declare(strict_types=1);

/**
 * Configuración de la aplicación.
 *
 * Primero busca variables de entorno (Railway, Docker, etc.).
 * Si no existen, usa los valores por defecto de XAMPP:
 * servidor 127.0.0.1, usuario root, sin contraseña, base "acme".
 */
return [
    'app' => [
        'nombre'  => 'Transportes ACME S.A.',
        'sistema' => 'Registro de vehículos',
    ],
    'db' => [
        'host'    => env('DB_HOST', 'MYSQLHOST') ?? '127.0.0.1',
        'puerto'  => (int) (env('DB_PORT', 'MYSQLPORT') ?? '3306'),
        'nombre'  => env('DB_NAME') ?? 'acme',
        'usuario' => env('DB_USER', 'MYSQLUSER') ?? 'root',
        'clave'   => env('DB_PASS', 'MYSQLPASSWORD') ?? '',
    ],
];
