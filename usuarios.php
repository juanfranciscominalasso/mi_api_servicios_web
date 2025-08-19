<?php
$conexion = new mysqli("localhost", "root", "admin123", "proyecto_api");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$resultado = $conexion->query("SELECT * FROM usuarios");

$usuarios = [];
while($fila = $resultado->fetch_assoc()) {
    $usuarios[] = $fila;
}

header('Content-Type: application/json');
echo json_encode($usuarios);
?>
