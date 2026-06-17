<?php
include("conexion.php");

$registros_por_pagina = 5;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina_actual - 1) * $registros_por_pagina;
$query_total = "SELECT COUNT(*) as total FROM Ciudades";
$resultado_total = mysqli_query($link, $query_total);
$fila_total = mysqli_fetch_array($resultado_total);
$total_registros = $fila_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);
$query = "SELECT * FROM Ciudades LIMIT $inicio, $registros_por_pagina";
$resultado = mysqli_query($link, $query) or die(mysqli_error($link));
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Listado de Ciudades</h2>
    <table border="1">
        <tr>
            <th>ID</th><th>Ciudad</th><th>País</th><th>Habitantes</th><th>Superficie</th><th>Tiene Metro</th><th>Acciones</th>
        </tr>
        <?php
        while ($fila = mysqli_fetch_array($resultado)) {
            $metro = $fila['tiene Metro'] == 1 ? "Sí" : "No";
            echo "<tr>";
            echo "<td>" . $fila['id'] . "</td>";
            echo "<td>" . $fila['ciudad'] . "</td>";
            echo "<td>" . $fila['país'] . "</td>";
            echo "<td>" . $fila['habitantes'] . "</td>";
            echo "<td>" . $fila['superficie'] . "</td>";
            echo "<td>" . $metro . "</td>";
            echo "<td>
                    <a href='modificacion.php?id=" . $fila['id'] . "'>Modificar</a> | 
                    <a href='baja.php?id=" . $fila['id'] . "' onclick='return confirm(\"¿Seguro que desea eliminar?\")'>Eliminar</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>

    <p>
        <?php if ($pagina_actual > 1): ?>
            <a href="listado.php?pagina=<?php echo $pagina_actual - 1; ?>">Anterior</a>
        <?php endif; ?>

        Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?>

        <?php if ($pagina_actual < $total_paginas): ?>
            <a href="listado.php?pagina=<?php echo $pagina_actual + 1; ?>">Siguiente</a>
        <?php endif; ?>
    </p>

    <a href="index.php">Volver al menú principal</a>

<?php
mysqli_free_result($resultado);
mysqli_close($link);
?>
</body>
</html>