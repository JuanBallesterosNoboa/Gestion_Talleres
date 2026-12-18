<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Taller.php';

class TallerController
{
    private Taller $modelo;

    public function __construct()
    {
        $this->modelo = new Taller();
    }

    public function guardar(string $nombre, string $descripcion, string $fecha, string $ubicacion): bool
    {
        return $this->modelo->insertar($nombre, $descripcion, $fecha, $ubicacion);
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
