<?php
$host = "localhost";
$user = "root";
$password = ""; 
$database = "Capitales";

$link = mysqli_connect($host, $user, $password) or die("Error al conectar con el servidor: " . mysqli_error($link));

mysqli_select_db($link, $database) or die("Error al seleccionar la base de datos: " . mysqli_error($link));
?>