<?php
declare(strict_types=1);

/**
 * Acceso a datos de la tabla vehiculos.
 */
final class VehiculoModelo
{
    /** Columnas del conductor (c_) y del propietario (p_) para las consultas con JOIN. */
    private const COLUMNAS_PERSONAS = '
        c.cedula AS c_cedula, c.primer_nombre AS c_primer_nombre, c.segundo_nombre AS c_segundo_nombre,
        c.apellidos AS c_apellidos, c.direccion AS c_direccion, c.telefono AS c_telefono,
        cc.nombre AS c_ciudad, cc.departamento AS c_departamento,
        p.cedula AS p_cedula, p.primer_nombre AS p_primer_nombre, p.segundo_nombre AS p_segundo_nombre,
        p.apellidos AS p_apellidos, p.direccion AS p_direccion, p.telefono AS p_telefono,
        pc.nombre AS p_ciudad, pc.departamento AS p_departamento';

    private const JOINS = '
          FROM vehiculos v
         INNER JOIN marcas   m  ON m.id  = v.marca_id
         INNER JOIN personas c  ON c.id  = v.conductor_id
         INNER JOIN ciudades cc ON cc.id = c.ciudad_id
         INNER JOIN personas p  ON p.id  = v.propietario_id
         INNER JOIN ciudades pc ON pc.id = p.ciudad_id';

    /** Busca por placa, marca, color, o nombre/cédula del conductor o propietario. */
    private const FILTRO = "
         WHERE v.placa LIKE :b1 OR m.nombre LIKE :b2 OR v.color LIKE :b3
            OR c.cedula LIKE :b4 OR p.cedula LIKE :b5
            OR CONCAT_WS(' ', c.primer_nombre, c.segundo_nombre, c.apellidos) LIKE :b6
            OR CONCAT_WS(' ', p.primer_nombre, p.segundo_nombre, p.apellidos) LIKE :b7";

    public static function listar(string $buscar = ''): array
    {
        $sql = 'SELECT v.*, m.nombre AS marca, ' . self::COLUMNAS_PERSONAS . self::JOINS;
        [$sql, $parametros] = self::aplicarFiltro($sql, $buscar);
        $sql .= ' ORDER BY v.placa';

        $st = Database::conexion()->prepare($sql);
        $st->execute($parametros);
        return $st->fetchAll();
    }

    /**
     * Informe solicitado: placa, marca, nombre completo del conductor
     * y nombre completo del propietario.
     */
    public static function informe(string $buscar = ''): array
    {
        $sql = "SELECT v.placa, m.nombre AS marca,
                       CONCAT_WS(' ', c.primer_nombre, c.segundo_nombre, c.apellidos) AS conductor,
                       CONCAT_WS(' ', p.primer_nombre, p.segundo_nombre, p.apellidos) AS propietario"
            . self::JOINS;
        [$sql, $parametros] = self::aplicarFiltro($sql, $buscar);
        $sql .= ' ORDER BY v.placa';

        $st = Database::conexion()->prepare($sql);
        $st->execute($parametros);
        return $st->fetchAll();
    }

    public static function buscarPorId(int $id): ?array
    {
        $st = Database::conexion()->prepare(
            'SELECT v.*, m.nombre AS marca, ' . self::COLUMNAS_PERSONAS . self::JOINS . ' WHERE v.id = ?'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function existePlaca(string $placa, int $excluirId = 0): bool
    {
        $st = Database::conexion()->prepare('SELECT 1 FROM vehiculos WHERE placa = ? AND id <> ?');
        $st->execute([$placa, $excluirId]);
        return (bool) $st->fetchColumn();
    }

    public static function totales(): array
    {
        return Database::conexion()->query(
            "SELECT
                (SELECT COUNT(*) FROM vehiculos)                        AS vehiculos,
                (SELECT COUNT(*) FROM vehiculos WHERE tipo = 'PUBLICO')    AS publicos,
                (SELECT COUNT(*) FROM vehiculos WHERE tipo = 'PARTICULAR') AS particulares,
                (SELECT COUNT(*) FROM personas)                         AS personas"
        )->fetch();
    }

    public static function crear(array $d): int
    {
        $st = Database::conexion()->prepare(
            'INSERT INTO vehiculos (placa, color, marca_id, tipo, conductor_id, propietario_id)
             VALUES (:placa, :color, :marca_id, :tipo, :conductor_id, :propietario_id)'
        );
        $st->execute(self::parametros($d));
        return (int) Database::conexion()->lastInsertId();
    }

    public static function actualizar(int $id, array $d): void
    {
        $st = Database::conexion()->prepare(
            'UPDATE vehiculos
                SET placa = :placa, color = :color, marca_id = :marca_id, tipo = :tipo,
                    conductor_id = :conductor_id, propietario_id = :propietario_id
              WHERE id = :id'
        );
        $st->execute(self::parametros($d) + ['id' => $id]);
    }

    public static function eliminar(int $id): void
    {
        $st = Database::conexion()->prepare('DELETE FROM vehiculos WHERE id = ?');
        $st->execute([$id]);
    }

    private static function aplicarFiltro(string $sql, string $buscar): array
    {
        if ($buscar === '') {
            return [$sql, []];
        }
        $patron = "%{$buscar}%";
        $parametros = [];
        for ($i = 1; $i <= 7; $i++) {
            $parametros["b{$i}"] = $patron;
        }
        return [$sql . self::FILTRO, $parametros];
    }

    private static function parametros(array $d): array
    {
        return [
            'placa'          => $d['placa'],
            'color'          => $d['color'],
            'marca_id'       => $d['marca_id'],
            'tipo'           => $d['tipo'],
            'conductor_id'   => $d['conductor_id'],
            'propietario_id' => $d['propietario_id'],
        ];
    }
}
