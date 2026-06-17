<?php
session_start();
if(!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}
$conexion = mysqli_connect("localhost", "root", "", "Compras");
$query = "SELECT * FROM catálogo";
$resultado = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Catálogo de Productos</h2>
    <ul>
    <?php while($fila = mysqli_fetch_array($resultado)): ?>
        <li>
            <?php echo $fila['producto']; ?> - $<?php echo $fila['precio']; ?>
            <a href="agregar.php?id=<?php echo $fila['id']; ?>">Agregar al carrito</a>
        </li>
    <?php endwhile; ?>
    </ul>
    <a href="carrito.php">Ver mi carrito (<?php echo count($_SESSION['carrito']); ?> items)</a>
</body>
</html>