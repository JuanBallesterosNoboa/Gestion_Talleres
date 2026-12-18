<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Participante.php';

class ParticipanteController
{
    private Participante $modelo;

    public function __construct()
    {
        $this->modelo = new Participante();
    }

    public function guardar(string $nombre, string $apellido, string $email, string $telefono): bool
    {
        return $this->modelo->insertar($nombre, $apellido, $email, $telefono);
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
