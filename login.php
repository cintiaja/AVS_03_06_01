<?php
session_start();
require_once "conexion/config.php";

$clave  = $_POST['clave_u'] ?? '';
$contra = $_POST['contra_u'] ?? '';

if ($clave == '' || $contra == '') {
    die("Faltan datos");
}

// busca al usuario por su clave
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE clave_u = ?");
$stmt->bind_param("s", $clave);
$stmt->execute();
$resultado = $stmt->get_result();

if ($fila = $resultado->fetch_assoc()) {

    // compara lo que escribió con la contraseña revuelta
    if (password_verify($contra, $fila['contra_u'])) {

        // aquí se guarda el "pase"
        $_SESSION['id_u']    = $fila['id_u'];
        $_SESSION['clave_u'] = $fila['clave_u'];
        $_SESSION['foto_u']  = $fila['foto_u'];

        header("Location: principalVista.php");
        exit();
    } else {
        echo "Contraseña incorrecta";
    }
} else {
    echo "Ese usuario no existe";
}
?>