<?php
// eliminar.php

require_once 'includes/conexion.php';
require_once 'includes/funciones.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];
eliminarTarea($pdo, $id);

header('Location: index.php');
exit();