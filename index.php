<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - UGB Inscripción</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="contenedor">
        <h2>Acceso al sistema</h2>
        <form action="validar.php" method="post">
            <label>Usuario:</label>
            <input type="text" name="usuario" required>
            <label>Contraseña:</label>
            <input type="password" name="clave" required>
            <button type="submit">Ingresar</button>
        </form> <p style="text-align:center; margin-top:15px;">
            <a href="lista.php">Ver estudiantes inscritos</a>
        </p>
    </div>
</body>
</html>
