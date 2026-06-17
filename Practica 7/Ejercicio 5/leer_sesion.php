<?php
session_start();
echo "Usuario recuperado: " . $_SESSION['usuario'] . "<br>";
echo "Clave recuperada: " . $_SESSION['clave'];
?>