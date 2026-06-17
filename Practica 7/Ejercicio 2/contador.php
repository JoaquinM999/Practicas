<?php
if (isset($_COOKIE['contador'])) {
    $visitas = $_COOKIE['contador'] + 1;
    $mensaje = "Has visitado esta página $visitas veces.";
} else {
    $visitas = 1;
    $mensaje = "¡Bienvenido! Es la primera vez que visitas esta página.";
}
setcookie("contador", $visitas, time() + (86400 * 365), "/");
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Contador con Cookies</h2>
    <p><?php echo $mensaje; ?></p>
</body>
</html>