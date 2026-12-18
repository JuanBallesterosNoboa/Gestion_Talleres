<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/conexion.php';

class Participante
{
    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->conectar();
    }

    public function insertar(string $nombre, string $apellido, string $email, string $telefono): bool
    {
        $stmt = $this->conexion->prepare(
            'INSERT INTO Participantes (nombre, apellido, email, telefono) VALUES (?, ?, ?, ?)'
        );
        return $stmt->execute([$nombre, $apellido, $email, $telefono]);
    }

    public function listar(): array
    {
        return $this->conexion
            ->query('SELECT participante_id, nombre, apellido, email, telefono FROM Participantes ORDER BY participante_id DESC')
            ->fetchAll();
    }

    public function eliminar(int $id): bool
    {
        try {
            $stmt = $this->conexion->prepare('DELETE FROM Participantes WHERE participante_id = ?');
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1451) {
                throw new RuntimeException('No se puede eliminar el participante porque tiene inscripciones.');
            }
            throw $e;
        }
    }
}
