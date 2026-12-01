<!DOCTYPE html>
<html lang = "es">
<head>
    <meta charset="UTF-8">
    <title>HOME</title>
    <link rel="stylesheet" href="diseno.css">

    <style>
        Body{
            background-image:url("imag/azul.jpeg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            text-align: center;
        }
        .contenedor{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
    </style>
</head>
<body>
    <main class="contenedor">
        <div>
    <h1>INICIO DE SESION</h1>

    <form action = "login.php" method = "POST">

    <h4>USUARIO</h4>
        <input type="text" name="clave_u" required>

    <h4>CONTRASEÑA</h4>
        <input type ="password" name = "contra_u" required>

    <br>
    <br>
    <br>
    <button type ="submit">Iniciar Sesion</button>

</form>
</div>
</main>

    
</body>
</html>