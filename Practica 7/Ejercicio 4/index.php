<!DOCTYPE html>
<html>
<body>
    <h1>El Diario Digital</h1>
    <hr>
    <?php
    $preferencia = isset($_COOKIE['titular_fav']) ? $_COOKIE['titular_fav'] : "todos";

    if ($preferencia == "politica" || $preferencia == "todos") {
        echo "<h3>Noticia Política: Elecciones inminentes</h3>";
    }
    if ($preferencia == "economica" || $preferencia == "todos") {
        echo "<h3>Noticia Económica: El mercado reacciona favorablemente</h3>";
    }
    if ($preferencia == "deportiva" || $preferencia == "todos") {
        echo "<h3>Noticia Deportiva: Campeonato definido en el último minuto</h3>";
    }
    ?>
    <hr>
    <form action="configurar.php" method="post">
        Seleccione su titular preferido:<br>
        <input type="radio" name="titular" value="politica"> Política<br>
        <input type="radio" name="titular" value="economica"> Económica<br>
        <input type="radio" name="titular" value="deportiva"> Deportiva<br>
        <input type="submit" value="Guardar Configuración">
    </form>
    <br>
    <a href="borrar.php">Borrar mi preferencia (Ver todos los titulares)</a>
</body>
</html>