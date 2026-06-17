<?php
session_start();
if (!isset($_SESSION["paginas_visitadas"])) {
    $_SESSION["paginas_visitadas"] = 1;
} else {
    $_SESSION["paginas_visitadas"]++;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contador de páginas visitadas</title>
</head>
<body>
    <h2>Monitoreo de Sesión</h2>
    
    <p>
        Durante esta sesión actual, has visitado un total de: 
        <strong><?php echo $_SESSION["paginas_visitadas"]; ?></strong> página(s).
    </p>

    <p>
        <a href="contador_sesion.php">Haz clic aquí para recargar esta misma página</a> 
        y ver cómo el contador aumenta (simulando la navegación dentro del sitio).
    </p>
    
    <hr>
    <p><small>Nota: A diferencia del contador de la Práctica 4 (que contaba el tráfico global), este número se reiniciará si cierras por completo tu navegador.</small></p>
</body>
</html>