<?php 


/* ── 1. Obtener todas las tareas ──────────────────────── */
function obtenerTareas($pdo) {
    $resultado = $pdo->query("SELECT * FROM tareas ORDER BY fecha_creacion DESC");
    return $resultado->fetchAll(PDO::FETCH_ASSOC);
}

/* ── 2. Validar datos de una tarea ────────────────────── */
function validarTarea($titulo, $descripcion, $estado) {
    $errores = [];

    // Validar título
    if (empty(trim($titulo))) {
        $errores[] = "El título es obligatorio.";
    } elseif (strlen(trim($titulo)) < 3) {
        $errores[] = "El título debe tener al menos 3 caracteres.";
    } elseif (strlen(trim($titulo)) > 100) {
        $errores[] = "El título no puede superar los 100 caracteres.";
    }

    // Validar descripción
    if (strlen(trim($descripcion)) > 500) {
        $errores[] = "La descripción no puede superar los 500 caracteres.";
    }

    // Validar estado
    $estadosValidos = ['pendiente', 'en progreso', 'completada'];
    if (!in_array($estado, $estadosValidos)) {
        $errores[] = "El estado debe ser: pendiente, en progreso o completada.";
    }

    return $errores;
}

/* ── 3. Crear una nueva tarea ─────────────────────────── */
function crearTarea($pdo, $titulo, $descripcion, $estado) {
    $stmt = $pdo->prepare("
        INSERT INTO tareas (titulo, descripcion, estado)
        VALUES (:titulo, :descripcion, :estado)
    ");

    return $stmt->execute([ #array asociativo
        ':titulo'      => $titulo,
        ':descripcion' => $descripcion,
        ':estado'      => $estado
    ]);
}

/* ── 4. Obtener una tarea por ID ──────────────────────── */
function obtenerTarea ($pdo, $id){
 $stmt = $pdo->prepare("SELECT * FROM  tareas WHERE id = :id");
 $stmt -> execute ([':id' => $id]);
 return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ── 5. Actualizar una tarea existente ────────────────── */
function actualizarTarea($pdo, $id, $titulo, $descripcion, $estado) {
    $stmt = $pdo->prepare("
        UPDATE tareas
        SET titulo      = :titulo,
            descripcion = :descripcion,
            estado      = :estado
        WHERE id = :id
    ");

    return $stmt->execute([
        ':titulo'      => $titulo,
        ':descripcion' => $descripcion,
        ':estado'      => $estado,
        ':id'          => $id
    ]);
}

/* ── 6. Eliminar una tarea por ID ────────────────────── */
function eliminarTarea($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM tareas WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}