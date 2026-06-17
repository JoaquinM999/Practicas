<?php
include("conexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM Ciudades WHERE id = $id";
    mysqli_query($link, $query) or die("Error al eliminar: " . mysqli_error($link));
    header("Location: listado.php");
}
mysqli_close($link);
?>