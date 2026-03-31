<?php
// ver.php

require_once 'includes/conexion.php';
require_once 'includes/funciones.php';

// Verificar que el ID existe en la URL
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id    = $_GET['id'];
$tarea = obtenerTarea($pdo, $id);

// Si la tarea no existe
if (!$tarea) {
    include 'includes/header.php';
    ?>
    <div class="error">
        <p> La tarea con ID <strong><?= htmlspecialchars($id) ?></strong> no existe.</p>
    </div>
    <a href="index.php" class="btn btn-editar">← Volver a la lista</a>
    <?php
    include 'includes/footer.php';
    exit();
}

include 'includes/header.php';

// Clase CSS según el estado
$claseEstado = [
    'pendiente'   => 'estado-pendiente',
    'en progreso' => 'estado-progreso',
    'completada'  => 'estado-completada',
];
$clase = $claseEstado[$tarea['estado']] ?? '';
?>

<a href="index.php" style="display: inline-block; margin-bottom: 20px;">← Volver a la lista</a>

<div style="background: white; padding: 28px; border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);">

    <h1><?= htmlspecialchars($tarea['titulo']) ?></h1>

    <p style="margin: 16px 0; color: #555; line-height: 1.7;">
        <?= nl2br(htmlspecialchars($tarea['descripcion'])) ?>
    </p>

    <p><strong>Estado:</strong>
        <span class="<?= $clase ?>"><?= htmlspecialchars($tarea['estado']) ?></span>
    </p>

    <p style="margin-top: 10px; color: #888; font-size: 0.9rem;">
        <strong>Creada el:</strong> <?= $tarea['fecha_creacion'] ?>
    </p>

    <div style="margin-top: 24px; display: flex; gap: 10px;">
        <a href="editar.php?id=<?= $tarea['id'] ?>" class="btn btn-editar">✏️ Editar</a>
        <a href="eliminar.php?id=<?= $tarea['id'] ?>" class="btn btn-eliminar"
           onclick="return confirm('¿Seguro que quieres eliminar esta tarea?')">
             Eliminar
        </a>
    </div>

</div>

<?php include 'includes/footer.php'; ?>