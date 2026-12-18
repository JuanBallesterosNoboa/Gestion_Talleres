<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Inscripcion.php';

class InscripcionController
{
    private Inscripcion $modelo;

    public function __construct()
    {
        $this->modelo = new Inscripcion();
    }

    public function guardar(int $tallerId, int $participanteId): bool
    {
        return $this->modelo->insertar($tallerId, $participanteId);
    }

    public function mostrar(): array
    {
        return $this->modelo->listar();
    }

    public function eliminar(int $id): bool
    {
        return $this->modelo->eliminar($id);
    }
}
