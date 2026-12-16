<?php
declare(strict_types=1);

/**
 * Acceso a datos de la tabla personas (conductores y propietarios).
 */
final class PersonaModelo
{
    private const NOMBRE_SQL = "CONCAT_WS(' ', p.primer_nombre, p.segundo_nombre, p.apellidos)";

    public static function listar(string $buscar = ''): array
    {
        $sql = 'SELECT p.*, c.nombre AS ciudad, c.departamento,
                       (SELECT COUNT(*) FROM vehiculos v WHERE v.conductor_id = p.id)   AS total_conduce,
                       (SELECT COUNT(*) FROM vehiculos v WHERE v.propietario_id = p.id) AS total_propios
                  FROM personas p
                  INNER JOIN ciudades c ON c.id = p.ciudad_id';
        $parametros = [];

        if ($buscar !== '') {
            $sql .= ' WHERE p.cedula LIKE :buscar1 OR ' . self::NOMBRE_SQL . ' LIKE :buscar2';
            $parametros = ['buscar1' => "%{$buscar}%", 'buscar2' => "%{$buscar}%"];
        }
        $sql .= ' ORDER BY p.apellidos, p.primer_nombre';

        $st = Database::conexion()->prepare($sql);
        $st->execute($parametros);
        return $st->fetchAll();
    }

    /** Lista corta para los <select> del formulario de vehículos. */
    public static function opciones(): array
    {
        return Database::conexion()
            ->query('SELECT id, cedula, primer_nombre, segundo_nombre, apellidos
                       FROM personas ORDER BY apellidos, primer_nombre')
            ->fetchAll();
    }

    public static function buscarPorId(int $id): ?array
    {
        $st = Database::conexion()->prepare(
            'SELECT p.*, c.nombre AS ciudad, c.departamento
               FROM personas p
               INNER JOIN ciudades c ON c.id = p.ciudad_id
              WHERE p.id = ?'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function existe(int $id): bool
    {
        $st = Database::conexion()->prepare('SELECT 1 FROM personas WHERE id = ?');
        $st->execute([$id]);
        return (bool) $st->fetchColumn();
    }

    public static function existeCedula(string $cedula, int $excluirId = 0): bool
    {
        $st = Database::conexion()->prepare('SELECT 1 FROM personas WHERE cedula = ? AND id <> ?');
        $st->execute([$cedula, $excluirId]);
        return (bool) $st->fetchColumn();
    }

    /** Cantidad de vehículos en los que la persona es conductor o propietario. */
    public static function vehiculosAsociados(int $id): int
    {
        $st = Database::conexion()->prepare(
            'SELECT COUNT(*) FROM vehiculos WHERE conductor_id = ? OR propietario_id = ?'
        );
        $st->execute([$id, $id]);
        return (int) $st->fetchColumn();
    }

    public static function crear(array $d): int
    {
        $st = Database::conexion()->prepare(
            'INSERT INTO personas
                    (cedula, primer_nombre, segundo_nombre, apellidos, direccion, telefono, ciudad_id)
             VALUES (:cedula, :primer_nombre, :segundo_nombre, :apellidos, :direccion, :telefono, :ciudad_id)'
        );
        $st->execute(self::parametros($d));
        return (int) Database::conexion()->lastInsertId();
    }

    public static function actualizar(int $id, array $d): void
    {
        $st = Database::conexion()->prepare(
            'UPDATE personas
                SET cedula = :cedula, primer_nombre = :primer_nombre, segundo_nombre = :segundo_nombre,
                    apellidos = :apellidos, direccion = :direccion, telefono = :telefono,
                    ciudad_id = :ciudad_id
              WHERE id = :id'
        );
        $st->execute(self::parametros($d) + ['id' => $id]);
    }

    public static function eliminar(int $id): void
    {
        $st = Database::conexion()->prepare('DELETE FROM personas WHERE id = ?');
        $st->execute([$id]);
    }

    private static function parametros(array $d): array
    {
        return [
            'cedula'         => $d['cedula'],
            'primer_nombre'  => $d['primer_nombre'],
            'segundo_nombre' => $d['segundo_nombre'],
            'apellidos'      => $d['apellidos'],
            'direccion'      => $d['direccion'],
            'telefono'       => $d['telefono'],
            'ciudad_id'      => $d['ciudad_id'],
        ];
    }
}
