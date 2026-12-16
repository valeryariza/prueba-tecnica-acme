<?php
declare(strict_types=1);

/**
 * Limpieza y validación de los datos que llegan de los formularios.
 * Todo se valida en el servidor, aunque el navegador ya haga una
 * validación previa con HTML5.
 */
final class Validador
{
    private const PATRON_NOMBRE    = "/^\\p{L}+(?:[ '\\-]\\p{L}+)*$/u";
    private const PATRON_DIRECCION = '/^[\p{L}\p{N}\s#\-.,°ºª\/]+$/u';
    private const PATRON_PLACA     = '/^[A-Z]{3}(?:[0-9]{3}|[0-9]{2}[A-Z])$/';
    private const TIPOS_VEHICULO   = ['PARTICULAR', 'PUBLICO'];

    /**
     * @return array{0: array, 1: array<string,string>} [datos limpios, errores]
     */
    public static function persona(array $entrada): array
    {
        $datos = [
            'cedula'         => preg_replace('/[\s.,]/', '', (string) ($entrada['cedula'] ?? '')),
            'primer_nombre'  => self::nombrePropio($entrada['primer_nombre'] ?? ''),
            'segundo_nombre' => self::nombrePropio($entrada['segundo_nombre'] ?? ''),
            'apellidos'      => self::nombrePropio($entrada['apellidos'] ?? ''),
            'direccion'      => self::espacios($entrada['direccion'] ?? ''),
            'telefono'       => self::telefono($entrada['telefono'] ?? ''),
            'ciudad_id'      => (int) ($entrada['ciudad_id'] ?? 0),
        ];
        $errores = [];

        if ($datos['cedula'] === '') {
            $errores['cedula'] = 'La cédula es obligatoria.';
        } elseif (!preg_match('/^[0-9]{5,10}$/', $datos['cedula'])) {
            $errores['cedula'] = 'La cédula debe tener solo números, entre 5 y 10 dígitos.';
        } elseif ($datos['cedula'][0] === '0') {
            $errores['cedula'] = 'La cédula no puede empezar por cero.';
        }

        self::validarNombre($datos['primer_nombre'], 'primer_nombre', 'El primer nombre', 30, true, $errores);
        self::validarNombre($datos['segundo_nombre'], 'segundo_nombre', 'El segundo nombre', 30, false, $errores);
        self::validarNombre($datos['apellidos'], 'apellidos', 'Los apellidos', 60, true, $errores);

        if ($datos['direccion'] === '') {
            $errores['direccion'] = 'La dirección es obligatoria.';
        } elseif (mb_strlen($datos['direccion']) < 5) {
            $errores['direccion'] = 'La dirección es muy corta.';
        } elseif (mb_strlen($datos['direccion']) > 100) {
            $errores['direccion'] = 'La dirección no puede superar 100 caracteres.';
        } elseif (!preg_match(self::PATRON_DIRECCION, $datos['direccion'])) {
            $errores['direccion'] = 'La dirección tiene caracteres no permitidos.';
        }

        if ($datos['telefono'] === '') {
            $errores['telefono'] = 'El teléfono es obligatorio.';
        } elseif (!preg_match('/^[0-9]{10}$/', $datos['telefono'])) {
            $errores['telefono'] = 'El teléfono debe tener 10 dígitos (ej. 3001234567 o 6053456789).';
        }

        if ($datos['ciudad_id'] <= 0) {
            $errores['ciudad_id'] = 'Selecciona la ciudad.';
        }

        if ($datos['segundo_nombre'] === '') {
            $datos['segundo_nombre'] = null;
        }

        return [$datos, $errores];
    }

    /**
     * @return array{0: array, 1: array<string,string>} [datos limpios, errores]
     */
    public static function vehiculo(array $entrada): array
    {
        $datos = [
            'placa'          => strtoupper(preg_replace('/[\s\-]/', '', (string) ($entrada['placa'] ?? ''))),
            'color'          => self::nombrePropio($entrada['color'] ?? ''),
            'marca_id'       => (int) ($entrada['marca_id'] ?? 0),
            'tipo'           => strtoupper(trim((string) ($entrada['tipo'] ?? ''))),
            'conductor_id'   => (int) ($entrada['conductor_id'] ?? 0),
            'propietario_id' => (int) ($entrada['propietario_id'] ?? 0),
        ];
        $errores = [];

        if ($datos['placa'] === '') {
            $errores['placa'] = 'La placa es obligatoria.';
        } elseif (!preg_match(self::PATRON_PLACA, $datos['placa'])) {
            $errores['placa'] = 'Formato de placa no válido. Usa ABC123 (carro) o ABC12D (moto).';
        }

        if ($datos['color'] === '') {
            $errores['color'] = 'El color es obligatorio.';
        } elseif (mb_strlen($datos['color']) > 30) {
            $errores['color'] = 'El color no puede superar 30 caracteres.';
        } elseif (!preg_match('/^\p{L}+(?:\s\p{L}+)*$/u', $datos['color'])) {
            $errores['color'] = 'El color solo puede tener letras y espacios.';
        }

        if ($datos['marca_id'] <= 0) {
            $errores['marca_id'] = 'Selecciona la marca.';
        }

        if (!in_array($datos['tipo'], self::TIPOS_VEHICULO, true)) {
            $errores['tipo'] = 'Selecciona si el vehículo es particular o público.';
        }

        if ($datos['conductor_id'] <= 0) {
            $errores['conductor_id'] = 'Selecciona el conductor.';
        }

        if ($datos['propietario_id'] <= 0) {
            $errores['propietario_id'] = 'Selecciona el propietario.';
        }

        return [$datos, $errores];
    }

    // -----------------------------------------------------------------

    private static function validarNombre(
        ?string $valor,
        string $campo,
        string $etiqueta,
        int $maximo,
        bool $obligatorio,
        array &$errores
    ): void {
        if ($valor === null || $valor === '') {
            if ($obligatorio) {
                $errores[$campo] = $etiqueta . ($campo === 'apellidos' ? ' son obligatorios.' : ' es obligatorio.');
            }
            return;
        }
        if (mb_strlen($valor) > $maximo) {
            $errores[$campo] = $etiqueta . " no puede superar {$maximo} caracteres.";
        } elseif (!preg_match(self::PATRON_NOMBRE, $valor)) {
            $errores[$campo] = $etiqueta . ' solo puede tener letras y espacios.';
        }
    }

    /** Quita espacios repetidos y los de los extremos. */
    private static function espacios(mixed $valor): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', (string) $valor));
    }

    /** "  juan   CARLOS " => "Juan Carlos" */
    private static function nombrePropio(mixed $valor): string
    {
        $texto = self::espacios($valor);
        return $texto === '' ? '' : mb_convert_case(mb_strtolower($texto, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }

    /** Deja solo los dígitos y quita el indicativo +57 si lo escribieron. */
    private static function telefono(mixed $valor): string
    {
        $texto = trim((string) $valor);
        if (preg_match('/[^0-9\s\-()+]/', $texto)) {
            return $texto; // tiene letras: se deja igual para que falle la validación
        }
        $digitos = preg_replace('/\D/', '', $texto);
        if (strlen($digitos) === 12 && str_starts_with($digitos, '57')) {
            $digitos = substr($digitos, 2);
        }
        return $digitos;
    }
}
