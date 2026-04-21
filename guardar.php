
<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$carrera = $_POST['carrera'];
$modalidad = $_POST['modalidad'];
$correo = $_POST['correo'];

$sql = "INSERT INTO estudiantes (nombre, carrera, modalidad, correo) 
        VALUES ('$nombre', '$carrera', '$modalidad', '$correo')";

if (mysqli_query($conn, $sql)) {
    echo "Registro exitoso. <a href='registro.php'>Volver</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
