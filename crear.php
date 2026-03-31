<?php

require_once 'includes/conexion.php';
require_once 'includes/funciones.php';

$errores     = [];
$titulo      = '';
$descripcion = '';
$estado      = 'pendiente';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo      = trim($_POST['titulo']      ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $estado      = trim($_POST['estado']      ?? '');

    $errores = validarTarea($titulo, $descripcion, $estado);

    if (empty($errores)) {
        crearTarea($pdo, $titulo, $descripcion, $estado);
        header('Location: index.php');
        exit();
    }
}

include 'includes/header.php';
?>

<h1> Nueva Tarea</h1>

<?php if (!empty($errores)): ?>
    <div class="error">
        <?php foreach ($errores as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="crear.php">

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
        <option value="pendiente"    <?= $estado === 'pendiente'    ? 'selected' : '' ?>>Pendiente</option>
        <option value="en progreso"  <?= $estado === 'en progreso'  ? 'selected' : '' ?>>En progreso</option>
        <option value="completada"   <?= $estado === 'completada'   ? 'selected' : '' ?>>Completada</option>
    </select>

    <button type="submit" class="btn btn-crear">Guardar Tarea</button>
    <a href="index.php" class="btn btn-editar">Cancelar</a>

</form>

<?php include 'includes/footer.php'; ?>