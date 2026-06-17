<?php
session_start();
$conexion = mysqli_connect("localhost", "root", "", "base2") or die("Error");

$mail = mysqli_real_escape_string($conexion, $_POST['mail']);
$query = "SELECT nombre FROM alumnos WHERE mail = '$mail'";
$resultado = mysqli_query($conexion, $query);

if ($fila = mysqli_fetch_array($resultado)) {
    $_SESSION['nombre'] = $fila['nombre'];
    echo "Autenticación exitosa. <a href='bienvenida.php'>Ingresar al sistema</a>";
} else {
    echo "El mail no existe en la base de datos.";
}
mysqli_close($conexion);
?>