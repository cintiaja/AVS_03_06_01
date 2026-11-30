<?php
$conexion = new mysqli("localhost", "root", "", "AVS_03_04_01");

if ($conexion->connect_error) {
    die("No se pudo conectar: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4"); // para que salgan bien los acentos
?>