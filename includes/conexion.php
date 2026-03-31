<?php 
$host = 'localhost';
$dbname = 'sistema_tareas';
$usuario = 'root';
$password = '';

try { 
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $usuario, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}catch (PDOException $e) {
    echo "Error de conexion: " . $e->getMessage();
    exit;

}
?>