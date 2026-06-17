<?php
session_start();
$_SESSION['usuario'] = $_POST['user'];
$_SESSION['clave'] = $_POST['pass']; // Nota: En sistemas reales nunca se guarda la clave plana en sesión.
echo "Variables de sesión creadas. <a href='leer_sesion.php'>Ir a la tercera página</a>";
?>