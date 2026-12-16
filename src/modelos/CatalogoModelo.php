<?php
declare(strict_types=1);

/**
 * Consultas a las tablas de catálogo (ciudades y marcas).
 */
final class CatalogoModelo
{
    public static function ciudades(): array
    {
        return Database::conexion()
            ->query('SELECT id, nombre, departamento FROM ciudades ORDER BY nombre, departamento')
            ->fetchAll();
    }

    public static function marcas(): array
    {
        // "Otra" se muestra al final de la lista
        return Database::conexion()
            ->query("SELECT id, nombre FROM marcas ORDER BY nombre = 'Otra', nombre")
            ->fetchAll();
    }

    public static function existeCiudad(int $id): bool
    {
        $sql = 'SELECT 1 FROM ciudades WHERE id = ?';
        $st = Database::conexion()->prepare($sql);
        $st->execute([$id]);
        return (bool) $st->fetchColumn();
    }

    public static function existeMarca(int $id): bool
    {
        $st = Database::conexion()->prepare('SELECT 1 FROM marcas WHERE id = ?');
        $st->execute([$id]);
        return (bool) $st->fetchColumn();
    }
}
