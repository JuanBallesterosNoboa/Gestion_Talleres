<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../controllers/TallerController.php';

$controlador = new TallerController();

function redirigir(string $mensaje, string $tipo = 'exito'): never
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    header('Location: talleres.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['eliminar_id'])) {
            $id = filter_var($_POST['eliminar_id'], FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                redirigir('ID de taller no válido.', 'error');
            }
            $controlador->eliminar($id);
            redirigir('Taller eliminado correctamente.');
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $fecha = trim($_POST['fecha'] ?? '');
        $ubicacion = trim($_POST['ubicacion'] ?? '');

        if ($nombre === '' || $descripcion === '' || $fecha === '' || $ubicacion === '') {
            redirigir('Complete todos los campos.', 'error');
        }
        $fechaValida = DateTime::createFromFormat('!Y-m-d', $fecha);
        if (!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha) {
            redirigir('Ingrese una fecha válida.', 'error');
        }
        $controlador->guardar($nombre, $descripcion, $fecha, $ubicacion);
        redirigir('Taller registrado correctamente.');
    } catch (Throwable $e) {
        redirigir($e instanceof RuntimeException ? $e->getMessage() : 'No se pudo completar la operación.', 'error');
    }
}

$talleres = $controlador->mostrar();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Talleres - Gestión de Talleres</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
<div class="contenedor">
    <nav class="nav"><a href="../index.php">Volver al inicio</a><span>Talleres</span></nav>
    <h1>Talleres</h1>

    <?php if ($flash): ?>
        <div class="alerta <?= htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($flash['mensaje'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <section class="panel">
        <h2>Registrar taller</h2>
        <form method="post" class="formulario" id="form-taller">
            <label>Nombre
                <input type="text" name="nombre" maxlength="100" required>
            </label>
            <label>Fecha
                <input type="date" name="fecha" required>
            </label>
            <label>Descripción
                <textarea name="descripcion" maxlength="255" rows="3" required></textarea>
            </label>
            <label>Ubicación
                <input type="text" name="ubicacion" maxlength="120" required>
            </label>
            <button type="submit">Guardar taller</button>
        </form>
    </section>

    <section class="panel">
        <h2>Talleres registrados</h2>
        <?php if (!$talleres): ?>
            <p class="vacio">No hay talleres registrados.</p>
        <?php else: ?>
            <div class="tabla-wrap">
                <table>
                    <thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Fecha</th><th>Ubicación</th><th>Acción</th></tr></thead>
                    <tbody>
                    <?php foreach ($talleres as $t): ?>
                        <tr>
                            <td><?= (int)$t['taller_id'] ?></td>
                            <td><?= htmlspecialchars($t['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($t['descripcion'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($t['fecha'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($t['ubicacion'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <button class="btn-danger" type="submit" form="form-taller" formnovalidate
                                        name="eliminar_id" value="<?= (int)$t['taller_id'] ?>"
                                        onclick="return confirmarEliminacion('taller')">Eliminar</button>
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
