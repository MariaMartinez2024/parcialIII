<?php
include("conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estudiantes Inscritos - UGB</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="contenedor">
        <h2>Listado de Estudiantes Inscritos</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Carrera</th>
                    <th>Modalidad</th>
                    <th>Correo</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM estudiantes ORDER BY carrera ASC";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>".$row['id']."</td>
                                <td>".$row['nombre']."</td>
                                <td>".$row['carrera']."</td>
                                <td>".$row['modalidad']."</td>
                                <td>".$row['correo']."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No hay registros</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <p><a href="index.php">Volver al login</a></p>
    </div>
</body>
</html>
