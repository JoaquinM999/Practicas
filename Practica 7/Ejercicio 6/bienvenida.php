<?php
session_start();
if (isset($_SESSION['nombre'])) {
    echo "<h1>Bienvenido/a, " . $_SESSION['nombre'] . "!</h1>";
    echo "Puedes visitar esta página segura.";
} else {
    echo "Acceso denegado. No puede visitar esta página.";
}
?>