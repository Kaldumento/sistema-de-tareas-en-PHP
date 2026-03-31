<?php

require_once 'includes/conexion.php';
require_once 'includes/funciones.php';

$tareas = obtenerTareas($pdo);

include 'includes/header.php';
?>

<h1> Mis Tareas</h1>
<a href="crear.php" class="btn btn-crear" style="margin-bottom: 20px; display: inline-block;">
    + Nueva Tarea
</a>

<?php if (!empty($tareas)): 
    $claseEstado = [
    'pendiente'   => 'estado-pendiente',
    'en progreso' => 'estado-progreso',
    'completada'  => 'estado-completada',
];
    ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tareas as $tarea): ?>
            <tr>
                <td><?= $tarea['id'] ?></td>
                <td><?= htmlspecialchars($tarea['titulo']) ?></td>
                <td><?= htmlspecialchars($tarea['descripcion']) ?></td>
                <td>
                    <span class="<?= $claseEstado[$tarea['estado']] ?? '' ?>">
                        <?= htmlspecialchars($tarea['estado']) ?>
                    </span>
                </td>
                <td><?= $tarea['fecha_creacion'] ?></td>
                <td>
                    <a href="editar.php?id=<?= $tarea['id'] ?>" class="btn btn-editar">Editar</a>
                    <a href="eliminar.php?id=<?= $tarea['id'] ?>" class="btn btn-eliminar"
                       onclick="return confirm('¿Seguro que quieres eliminar esta tarea?')">
                        Eliminar
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php else: ?>
    <p style="color: #888; margin-top: 20px;">No hay tareas registradas. ¡Crea una nueva!</p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>