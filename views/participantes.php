<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../controllers/ParticipanteController.php';

$controlador = new ParticipanteController();

function redirigir(string $mensaje, string $tipo = 'exito'): never
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    header('Location: participantes.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['eliminar_id'])) {
            $id = filter_var($_POST['eliminar_id'], FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                redirigir('ID de participante no válido.', 'error');
            }
            $controlador->eliminar($id);
            redirigir('Participante eliminado correctamente.');
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if ($nombre === '' || $apellido === '' || $email === '' || $telefono === '') {
            redirigir('Complete todos los campos.', 'error');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            redirigir('Ingrese un correo electrónico válido.', 'error');
        }
        $controlador->guardar($nombre, $apellido, $email, $telefono);
        redirigir('Participante registrado correctamente.');
    } catch (Throwable $e) {
        redirigir($e instanceof RuntimeException ? $e->getMessage() : 'No se pudo completar la operación.', 'error');
    }
}

$participantes = $controlador->mostrar();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participantes - Gestión de Talleres</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
<div class="contenedor">
    <nav class="nav"><a href="../index.php">Volver al inicio</a><span>Participantes</span></nav>
    <h1>Participantes</h1>

    <?php if ($flash): ?>
        <div class="alerta <?= htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($flash['mensaje'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <section class="panel">
        <h2>Registrar participante</h2>
        <form method="post" class="formulario" id="form-participante">
            <label>Nombre
                <input type="text" name="nombre" maxlength="100" required>
            </label>
            <label>Apellido
                <input type="text" name="apellido" maxlength="100" required>
            </label>
            <label>Correo electrónico
                <input type="email" name="email" maxlength="120" required>
            </label>
            <label>Teléfono
                <input type="text" name="telefono" maxlength="20" required>
            </label>
            <button type="submit">Guardar participante</button>
        </form>
    </section>

    <section class="panel">
        <h2>Participantes registrados</h2>
        <?php if (!$participantes): ?>
            <p class="vacio">No hay participantes registrados.</p>
        <?php else: ?>
            <div class="tabla-wrap">
                <table>
                    <thead><tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Correo</th><th>Teléfono</th><th>Acción</th></tr></thead>
                    <tbody>
                    <?php foreach ($participantes as $p): ?>
                        <tr>
                            <td><?= (int)$p['participante_id'] ?></td>
                            <td><?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($p['apellido'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($p['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($p['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <button class="btn-danger" type="submit" form="form-participante" formnovalidate
                                        name="eliminar_id" value="<?= (int)$p['participante_id'] ?>"
                                        onclick="return confirmarEliminacion('participante')">Eliminar</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
<script src="../js/script.js"></script>
</body>
</html>
