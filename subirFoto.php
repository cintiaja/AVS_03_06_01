<?php
session_start();
require_once "conexion/config.php";

if (!isset($_SESSION['id_u'])) {
    header("Location: index.php");
    exit();
}

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

    // checa que sea imagen de a de veras
    $info = getimagesize($_FILES['foto']['tmp_name']);
    $permitidos = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_WEBP => "webp"];

    if ($info === false || !isset($permitidos[$info[2]])) {
        die("Solo jpg, png o webp");
    }

    $ruta = "usuario/foto_" . $_SESSION['id_u'] . "." . $permitidos[$info[2]];

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta)) {
        $stmt = $conexion->prepare("UPDATE usuarios SET foto_u = ? WHERE id_u = ?");
        $stmt->bind_param("si", $ruta, $_SESSION['id_u']);
        $stmt->execute();

        $_SESSION['foto_u'] = $ruta;
        header("Location: principalVista.php");
        exit();
    } else {
        die("No se pudo guardar la foto");
    }

} else {
    die("Elige una foto");
}
?>