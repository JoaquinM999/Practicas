<?php
function comprobar_nombre_usuario($nombre_usuario) { 
    if (strlen($nombre_usuario) < 3 || strlen($nombre_usuario) > 20) { 
        echo $nombre_usuario . " no es válido (Longitud incorrecta)<br>"; 
        return false;
    }
    
   
    $permitidos = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789-_"; 
    
    for ($i = 0; $i < strlen($nombre_usuario); $i++) { 
       
        if (strpos($permitidos, substr($nombre_usuario, $i, 1)) === false) { 
            echo $nombre_usuario . " no es válido (Contiene caracteres prohibidos)<br>";
            return false; 
        }
    }
    
    echo $nombre_usuario . " es válido<br>"; 
    return true; 
}
echo "<h3>Pruebas de validación de usuarios:</h3>";
comprobar_nombre_usuario("juan_perez99");
comprobar_nombre_usuario("al");
comprobar_nombre_usuario("ana@rosario");
?>