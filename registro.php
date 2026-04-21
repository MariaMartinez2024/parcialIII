<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    die("Acceso denegado. <a href='index.php'>Volver</a>");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inscripción UGB</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="contenedor">
        <h2>Formulario de inscripción</h2>
        <form action="guardar.php" method="post">
            <label>Nombre completo:</label>
            <input type="text" name="nombre" required>

            <label>Carrera:</label>
            <select name="carrera" required>
                <option value="Ingeniería en Sistemas">Ingeniería en Sistemas</option>
                <option value="Administración de Empresas">Administración de Empresas</option>
                <option value="Contaduría Pública">Contaduría Pública</option>
            </select>

            <label>Modalidad:</label>
            <input type="radio" name="modalidad" value="Presencial" required> Presencial
            <input type="radio" name="modalidad" value="Virtual" required> Virtual

            <label>Correo electrónico:</label>
            <input type="email" name="correo" required>

            <button type="submit">Registrar</button>
        </form>
    </div>
</body>
</html>
