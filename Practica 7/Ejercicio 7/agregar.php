<?php
session_start();
if(isset($_GET['id'])){
    array_push($_SESSION['carrito'], $_GET['id']);
}
header("Location: index.php");
?>