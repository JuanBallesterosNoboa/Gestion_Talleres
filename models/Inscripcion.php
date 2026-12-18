<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/conexion.php';

class Inscripcion
{
    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->conectar();
    }

    public function insertar(int $tallerId, int $participanteId): bool
    {
        $stmt = $this->conexion->prepare(
            'INSERT INTO Inscripciones (taller_id, participante_id) VALUES (?, ?)'
        );
        return $stmt->execute([$tallerId, $participanteId]);
    }

    public function listar(): array
    {
        $sql = 'SELECT i.inscripcion_id, t.nombre AS taller, '
             . 'CONCAT(p.nombre, " ", p.apellido) AS participante, p.email '
             . 'FROM Inscripciones i '
             . 'INNER JOIN Talleres t ON t.taller_id = i.taller_id '
             . 'INNER JOIN Participantes p ON p.participante_id = i.participante_id '
             . 'ORDER BY i.inscripcion_id DESC';
        return $this->conexion->query($sql)->fetchAll();
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->conexion->prepare('DELETE FROM Inscripciones WHERE inscripcion_id = ?');
        return $stmt->execute([$id]);
    }
}
