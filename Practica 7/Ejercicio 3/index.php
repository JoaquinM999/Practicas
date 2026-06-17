<?php
if (isset($_POST['usuario'])) {
    setcookie("ultimo_usuario", $_POST['usuario'], time() + (86400 * 30), "/");
    header("Location: index.php");
    exit();
}
$ultimo = isset($_COOKIE['ultimo_usuario']) ? $_COOKIE['ultimo_usuario'] : "";
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Ingreso al Sistema</h2>
    <form method="post" action="index.php">
        <label>Nombre de Usuario:</label>
        <input type="text" name="usuario" value="<?php echo htmlspecialchars($ultimo); ?>" required>
        <input type="submit" value="Ingresar y Recordar">
    </form>
</body>
</html>