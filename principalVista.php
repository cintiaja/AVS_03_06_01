<?php
session_start();

// si no hay sesión, de regreso al login
if (!isset($_SESSION['id_u'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú principal</title>
    <link rel="stylesheet" href="diseno.css">

    <style>
        Body{
            background-image:url("imag/fond.jpeg");
            backgroud-size: cover;
            background-position: center;
            backgroud-repeat: no-repeat;
            background-attachment: fixed;
        }
    </style>
</head>
<body>

    <header>
        <?php if (!empty($_SESSION['foto_u'])): ?>
            <img src="<?= htmlspecialchars($_SESSION['foto_u']) ?>" width="60" height="60" style="border-radius:50%; object-fit:cover;">
        <?php endif; ?>

        <span>Usuario: <?= htmlspecialchars($_SESSION['clave_u']) ?></span>
        <br>
        <br>
        <a href="logout.php">Cerrar sesión</a>
    </header>

    <form action="subirFoto.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required><br>
        <br>
        <button type="submit">Subir foto</button>
    </form>

    <h1>Productos</h1>
    <ul>
        <a href="productos/ProductoInsertar.php">Insertar</a>
        <br>
        <br>
        <a href="productos/ProductoLista.php">Mostrar</a>
    </ul>

</body>
</html>