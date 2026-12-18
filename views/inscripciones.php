<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../controllers/InscripcionController.php';
require_once __DIR__ . '/../models/Taller.php';
require_once __DIR__ . '/../models/Participante.php';

$controlador = new InscripcionController();
$tallerModelo = new Taller();
$participanteModelo = new Participante();

function redirigir(string $mensaje, string $tipo = 'exito'): never
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    header('Location: inscripciones.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['eliminar_id'])) {
            $id = filter_var($_POST['eliminar_id'], FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                redirigir('ID de inscripción no válido.', 'error');
            }
            $controlador->eliminar($id);
            redirigir('Inscripción eliminada correctamente.');
        }

        $tallerId = filter_var($_POST['taller_id'] ?? null, FILTER_VALIDATE_INT);
        $participanteId = filter_var($_POST['participante_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$tallerId || !$participanteId) {
            redirigir('Seleccione un taller y un participante.', 'error');
        }
        $controlador->guardar($tallerId, $participanteId);
        redirigir('Inscripción registrada correctamente.');
    } catch (Throwable $e) {
        if ($e instanceof PDOException && ($e->errorInfo[1] ?? null) === 1062) {
            redirigir('El participante ya está inscrito en ese taller.', 'error');
        }
        redirigir('No se pudo completar la operación.', 'error');
    }
}

$inscripciones = $controlador->mostrar();
$talleres = $tallerModelo->listar();
$participantes = $participanteModelo->listar();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscripciones - Gestión de Talleres</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
<div class="contenedor">
    <nav class="nav"><a href="../index.php">Volver al inicio</a><span>Inscripciones</span></nav>
    <h1>Inscripciones</h1>

    <?php if ($flash): ?>
        <div class="alerta <?= htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($flash['mensaje'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!$talleres || !$participantes): ?>
        <div class="alerta error">Primero registre al menos un taller y un participante.</div>
    <?php endif; ?>

    <section class="panel">
        <h2>Registrar inscripción</h2>
        <form method="post" class="formulario" id="form-inscripcion">
            <label>Taller
                <select name="taller_id" required <?= !$talleres ? 'disabled' : '' ?>>
                    <option value="">Seleccione un taller</option>
                    <?php foreach ($talleres as $t): ?>
                        <option value="<?= (int)$t['taller_id'] ?>">
                            <?= htmlspecialchars($t['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Participante
                <select name="participante_id" required <?= !$participantes ? 'disabled' : '' ?>>
                    <option value="">Seleccione un participante</option>
                    <?php foreach ($participantes as $p): ?>
                        <option value="<?= (int)$p['participante_id'] ?>">
                            <?= htmlspecialchars($p['nombre'] . ' ' . $p['apellido'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" <?= (!$talleres || !$participantes) ? 'disabled' : '' ?>>Guardar inscripción</button>
        </form>
    </section>

    <section class="panel">
        <h2>Inscripciones registradas</h2>
        <?php if (!$inscripciones): ?>
            <p class="vacio">No hay inscripciones registradas.</p>
        <?php else: ?>
            <div class="tabla-wrap">
                <table>
                    <thead><tr><th>ID</th><th>Taller</th><th>Participante</th><th>Correo</th><th>Acción</th></tr></thead>
                    <tbody>
                    <?php foreach ($inscripciones as $i): ?>
                        <tr>
                            <td><?= (int)$i['inscripcion_id'] ?></td>
                            <td><?= htmlspecialchars($i['taller'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($i['participante'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($i['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <button class="btn-danger" type="submit" form="form-inscripcion" formnovalidate
                                        name="eliminar_id" value="<?= (int)$i['inscripcion_id'] ?>"
                                        onclick="return confirmarEliminacion('inscripción')">Eliminar</button>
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
