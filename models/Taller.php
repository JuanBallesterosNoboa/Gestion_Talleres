<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/conexion.php';

class Taller
{
    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->conectar();
    }

    public function insertar(string $nombre, string $descripcion, string $fecha, string $ubicacion): bool
    {
        $stmt = $this->conexion->prepare(
            'INSERT INTO Talleres (nombre, descripcion, fecha, ubicacion) VALUES (?, ?, ?, ?)'
        );
        return $stmt->execute([$nombre, $descripcion, $fecha, $ubicacion]);
    }

    public function listar(): array
    {
        return $this->conexion
            ->query('SELECT taller_id, nombre, descripcion, fecha, ubicacion FROM Talleres ORDER BY taller_id DESC')
            ->fetchAll();
    }

    public function eliminar(int $id): bool
    {
        try {
            $stmt = $this->conexion->prepare('DELETE FROM Talleres WHERE taller_id = ?');
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1451) {
                throw new RuntimeException('No se puede eliminar el taller porque tiene inscripciones.');
            }
            throw $e;
        }
    }
}
