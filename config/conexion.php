<?php
declare(strict_types=1);

class Conexion
{
    private string $host = 'localhost';
    private string $usuario = 'root';
    private string $password = '';
    private string $base = 'gestion_talleres';

    public function conectar(): PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->base};charset=utf8mb4";

        return new PDO($dsn, $this->usuario, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
