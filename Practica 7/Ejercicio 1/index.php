<?php
if (isset($_POST['estilo'])) {
    $estilo_elegido = $_POST['estilo'];
    setcookie("estilo_css", $estilo_elegido, time() + (86400 * 30), "/");
    header("Location: index.php");
    exit();
}

$estilo_actual = isset($_COOKIE['estilo_css']) ? $_COOKIE['estilo_css'] : "lightgray";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Selector de Estilos</title>
    <style>
        body { background-color: <?php echo $estilo_actual; ?>; font-family: Arial; }
        .contenedor { background: white; padding: 20px; border-radius: 8px; width: 300px; }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Configurar Estilo</h2>
        <form method="post" action="index.php">
            <label>Seleccione el color de fondo:</label><br><br>
            <input type="radio" name="estilo" value="#ffcccc"> Rojo claro<br>
            <input type="radio" name="estilo" value="#ccffcc"> Verde claro<br>
            <input type="radio" name="estilo" value="#ccccff"> Azul claro<br><br>
            <input type="submit" value="Guardar Preferencia">
        </form>
    </div>
</body>
</html>