<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ciudad = $_POST['ciudad'];
    $pais = $_POST['pais'];
    $habitantes = $_POST['habitantes'];
    $superficie = $_POST['superficie'];
    $tiene_metro = isset($_POST['tiene_metro']) ? 1 : 0; 
    $query = "INSERT INTO Ciudades (ciudad, país, habitantes, superficie, `tiene Metro`) 
              VALUES ('$ciudad', '$pais', '$habitantes', '$superficie', '$tiene_metro')";
    
    mysqli_query($link, $query) or die("Error en el alta: " . mysqli_error($link));
    
    echo "<p>Ciudad registrada con éxito.</p>";
    echo "<a href='index.php'>Volver al menú</a>";
    mysqli_close($link);
    exit();
}
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Alta de Ciudad</h2>
    <form method="post" action="alta.php">
        Ciudad: <input type="text" name="ciudad" required><br>
        País: <input type="text" name="pais" required><br>
        Habitantes: <input type="number" name="habitantes" required><br>
        Superficie: <input type="number" step="0.01" name="superficie" required><br>
        Tiene Metro: <input type="checkbox" name="tiene_metro" value="1"><br><br>
        <input type="submit" value="Guardar">
    </form>
</body>
</html>