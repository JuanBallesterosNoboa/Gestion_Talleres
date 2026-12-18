<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Talleres</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="contenedor">
    <header class="hero">
        <span class="etiqueta">SISTEMA DE GESTIÓN</span>
        <h1>Gestión de Talleres</h1>
        <p>SOFTWARE VI - JUAN BALLESTEROS</p>
    </header>

    <main class="menu">
        <a class="card" href="views/talleres.php">
            <strong>Talleres</strong>
            <small>Registrar y consultar talleres</small>
        </a>
        <a class="card" href="views/participantes.php">
            <strong>Participantes</strong>
            <small>Registrar y consultar participantes</small>
        </a>
        <a class="card" href="views/inscripciones.php">
            <strong>Inscripciones</strong>
            <small>Inscribir participantes en talleres</small>
        </a>
    </main>
</div>
</body>
</html>
