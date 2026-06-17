<?php
$destinatario = "usuario@ejemplo.com";
$asunto = "Prueba de correo con formato HTML";

// Cuerpo del mensaje estructurado en HTML
$cuerpo = "
<html>
<head>
  <title>Prueba de correo HTML</title>
</head>
<body>
  <h1 style='color: blue;'>¡Hola!</h1>
  <p>Esto es un script en PHP para poder enviar un correo electrónico, con formato HTML, a través del servidor.</p>
</body>
</html>
";

$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
$cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$cabeceras .= 'From: Servidor de Pruebas <pruebas@tusitio.com>' . "\r\n";

if (mail($destinatario, $asunto, $cuerpo, $cabeceras)) {
    echo "El correo HTML se envió correctamente.";
} else {
    echo "Hubo un error al intentar enviar el correo.";
}
?>