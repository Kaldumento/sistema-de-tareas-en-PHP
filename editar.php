<?php
// editar.php

require_once 'includes/conexion.php';
require_once 'includes/funciones.php';

$errores     = [];
$titulo      = '';
$descripcion = '';
$estado      = 'pendiente';

// ── Procesar POST ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = $_POST['id']          ?? '';
    $titulo      = trim($_POST['titulo']      ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $estado      = trim($_POST['estado']      ?? '');

    $errores = validarTarea($titulo, $descripcion, $estado);

    if (empty($errores)) {
        actualizarTarea($pdo, $id, $titulo, $descripcion, $estado);
        header('Location: index.php');
        exit();
    }

// ── Procesar GET ───────────────────────────────────────
} else {
    if (!isset($_GET['id'])) {
        header('Location: index.php');
        exit();
    }

    $id    = $_GET['id'];
    $tarea = obtenerTarea($pdo, $id);

    if (!$tarea) {
        header('Location: index.php');
        exit();
    }

    // Pre-llenar variables con los datos actuales de la BD
    $titulo      = $tarea['titulo'];
    $descripcion = $tarea['descripcion'];
    $estado      = $tarea['estado'];
}

include 'includes/header.php';
?>

<h1>Editar Tarea</h1>

<?php if (!empty($errores)): ?>
    <div class="error">
        <?php foreach ($errores as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="editar.php">

    <!-- ID oculto: imprescindible para saber qué tarea actualizar -->
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

    <label for="titulo">Título *</label>
    <input type="text"
           id="titulo"
           name="titulo"
           value="<?= htmlspecialchars($titulo) ?>"
           placeholder="Ej: Comprar leche">

    <label for="descripcion">Descripción</label>
    <textarea id="descripcion"
              name="descripcion"
              placeholder="Detalles opcionales..."><?= htmlspecialchars($descripcion) ?></textarea>

    <label for="estado">Estado *</label>
    <select id="estado" name="estado">
        <option  value="pendiente"   <?= $estado === 'pendiente'   ? 'selected' : '' ?>>Pendiente</option>
        <option  value="en progreso" <?= $estado === 'en progreso' ? 'selected' : '' ?>>En progreso</option>
        <option  value="completada"  <?= $estado === 'completada'  ? 'selected' : '' ?>>Completada</option>
    </select>

    <button type="submit" class="btn btn-editar">Guardar Cambios</button>
    <a href="index.php" class="btn btn-eliminar">Cancelar</a>

</form>

<?php include 'includes/footer.php'; ?>