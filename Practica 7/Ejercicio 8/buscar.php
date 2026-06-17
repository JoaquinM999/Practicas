<?php
$conexion = mysqli_connect("localhost", "root", "", "prueba") or die("Error DB");
$termino = mysqli_real_escape_string($conexion, $_POST['termino']);

// Búsqueda aproximada usando LIKE
$query = "SELECT * FROM buscador WHERE canciones LIKE '%$termino%'";
$resultado = mysqli_query($conexion, $query);

echo "<h2>Resultados:</h2><ul>";
while($fila = mysqli_fetch_array($resultado)){
    echo "<li>" . $fila['canciones'] . "</li>";
}
echo "</ul>";
mysqli_close($conexion);
?>