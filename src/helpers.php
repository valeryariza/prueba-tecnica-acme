<?php
declare(strict_types=1);

/**
 * Funciones de apoyo usadas en toda la aplicación.
 */

/** Devuelve el primer valor no vacío entre varias variables de entorno. */
function env(string ...$nombres): ?string
{
    foreach ($nombres as $nombre) {
        $valor = getenv($nombre);
        if ($valor !== false && $valor !== '') {
            return $valor;
        }
    }
    return null;
}

/** Escapa un valor para imprimirlo de forma segura en HTML. */
function e(mixed $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Redirige a otra página y termina la ejecución. */
function redirigir(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function es_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Lee un entero positivo de $_GET o $_POST (0 si no es válido). */
function entero_param(array $origen, string $clave): int
{
    $valor = filter_var($origen[$clave] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $valor === false ? 0 : (int) $valor;
}

/** Texto de búsqueda recortado a una longitud razonable. */
function texto_busqueda(): string
{
    return mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 60);
}

// ---------------------------------------------------------------------
//  Mensajes flash (se muestran una sola vez después de redirigir)
// ---------------------------------------------------------------------
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function obtener_flash(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

// ---------------------------------------------------------------------
//  Protección CSRF para los formularios POST
// ---------------------------------------------------------------------
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function verificar_csrf(): void
{
    $enviado = (string) ($_POST['csrf'] ?? '');
    if ($enviado === '' || !hash_equals(csrf_token(), $enviado)) {
        flash('error', 'La sesión del formulario expiró. Inténtalo de nuevo.');
        redirigir($_SERVER['HTTP_REFERER'] ?? 'index.php');
    }
}

// ---------------------------------------------------------------------
//  Formato
// ---------------------------------------------------------------------
function nombre_completo(array $fila, string $prefijo = ''): string
{
    $partes = [
        $fila[$prefijo . 'primer_nombre'] ?? '',
        $fila[$prefijo . 'segundo_nombre'] ?? '',
        $fila[$prefijo . 'apellidos'] ?? '',
    ];
    return trim(implode(' ', array_filter($partes, fn ($p) => $p !== null && $p !== '')));
}

function tipo_vehiculo(string $tipo): string
{
    return $tipo === 'PUBLICO' ? 'Público' : 'Particular';
}

function formato_telefono(string $telefono): string
{
    return strlen($telefono) === 10
        ? substr($telefono, 0, 3) . ' ' . substr($telefono, 3, 3) . ' ' . substr($telefono, 6)
        : $telefono;
}

function formato_cedula(string $cedula): string
{
    return number_format((int) $cedula, 0, ',', '.');
}

/** Clase CSS de error y mensaje para un campo del formulario. */
function campo_error(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? ' con-error' : '';
}

function mensaje_error(array $errores, string $campo): string
{
    return isset($errores[$campo])
        ? '<p class="error-campo" id="error-' . e($campo) . '">' . e($errores[$campo]) . '</p>'
        : '';
}
