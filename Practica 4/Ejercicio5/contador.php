<?php
$archivo = "contador.dat";
$abrir = fopen($archivo, "r"); 
$filesize = filesize($archivo);
$cont = ($filesize > 0) ? fread($abrir, $filesize) : 0; 
fclose($abrir); 
$cont = $cont + 1; 
$abrir = fopen($archivo, "w"); 
$guardar = fwrite($abrir, $cont); 
fclose($abrir); 
echo "<font face='arial' size='3'>Cantidad de visitas: " . $cont . "</font>";
?>